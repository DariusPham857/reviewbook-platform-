"""Integration checks against an isolated local Bookblog/MySQL instance.

Requires requests, Pillow and a running app at BOOKBLOG_URL (default 8071).
Creates and removes its own reviews; never use against a production database.
"""
import io
import json
import os
from pathlib import Path
import re
import html
import uuid
import requests
from PIL import Image

base = os.environ.get('BOOKBLOG_URL', 'http://127.0.0.1:8071')
session = requests.Session()
results = []

def check(name, condition):
    results.append({'test': name, 'pass': bool(condition)})
    if not condition:
        raise AssertionError(name)

def route(path):
    if path.startswith(('index.php', 'review.php', 'addreview.php', 'editreview.php', 'deletereview.php', 'contact.php', 'cover.php')):
        return 'model/' + path.replace('index.php', 'home.php', 1)
    return path

def get(path):
    return session.get(base + '/' + route(path), timeout=10)

def token(path):
    response = get(path)
    check('GET form ' + path, response.status_code == 200)
    return re.search(r'name="csrf_token" value="([a-f0-9]+)"', response.text).group(1)

def post(path, values, cover=None):
    files = None if cover is None else {'cover': cover}
    return session.post(base + '/' + route(path), data=values, files=files, allow_redirects=False, timeout=10)

image = io.BytesIO()
Image.new('RGB', (50, 70), '#234b48').save(image, 'PNG')
png = image.getvalue()
values = {'title': 'Integration ' + uuid.uuid4().hex[:8] + ' <script>alert(1)</script>', 'body': 'A thoughtful review.\nSecond line.',
          'rating': '4', 'author_id': '1', 'category_id': '1', 'review_date': '2026-11-06'}
try:
    check('list loads', get('index.php').status_code == 200)
    for path in ['review.php', 'review.php?id=-1', 'review.php?id[]=1', 'review.php?id=1%20OR%201=1']:
        check('invalid ID: ' + path, get(path).status_code == 400)
    check('missing review', get('review.php?id=999999').status_code == 404)
    for path in ['includes/DatabaseConnection.php', 'app/config/DatabaseConnection.php', 'app/models/ReviewModel.php', 'app/controllers/AddReviewController.php', 'app/views/layout.php', 'include/config.php', 'asset/templates/layout.html.php', 'asset/uploads/covers/test.php', 'PHPMailer/src/SMTP.php', 'model/review_form.php', '.env', 'uploads/test.php', 'var/sessions/test', 'scripts/schema.sql', 'docs/progress.md', '../bookblog/AGENT.md']:
        check('private path denied: ' + path, get(path).status_code == 404)
    response = session.put(base + '/addreview.php', timeout=10)
    check('method rejected', response.status_code == 405 and 'POST' in response.headers['Allow'])
    check('CSRF rejected', post('addreview.php', values).status_code == 403)
    csrf = token('addreview.php')
    values['csrf_token'] = csrf
    bad = dict(values, title='', rating='8', author_id='999999', review_date='2026-02-30')
    response = post('addreview.php', bad)
    check('invalid form retains input with field errors', response.status_code == 422 and 'title-error' in response.text and 'Second line.' in response.text)
    response = post('addreview.php', dict(values, **{'title[]': 'array'}, title=''))
    check('array input safely rejected', response.status_code == 422)
    check('NUL date rejected without exception', post('addreview.php', dict(values, review_date='2026-11-06\x00')).status_code == 422)
    check('fake image rejected', post('addreview.php', values, ('attack.png', b'<?php echo 1; ?>', 'image/png')).status_code == 422)
    check('oversize image rejected', post('addreview.php', values, ('large.png', png + b'x' * (2*1024*1024), 'image/png')).status_code == 422)
    response = post('addreview.php', values, ('cover.png', png, 'image/png'))
    check('create redirects', response.status_code == 303 and response.headers['Location'] == '/model/home.php')
    response = get('index.php')
    check('JOIN and escaping shown', 'Demo Reviewer' in response.text and 'Fiction' in response.text and '&lt;script&gt;' in response.text and '<script>' not in response.text)
    # Locate our own uniquely named row, even when the user has newer-dated reviews.
    review_id = re.search(r'href="/model/review.php\?id=(\d+)">' + re.escape(html.escape(values['title'])) + r'</a>', response.text).group(1)
    detail = get('review.php?id=' + review_id)
    check('detail loads and escapes text', detail.status_code == 200 and '&lt;script&gt;' in detail.text)
    cover = get('cover.php?id=' + review_id)
    check('cover serves image only', cover.status_code == 200 and cover.headers['Content-Type'] == 'image/png' and cover.content == png)
    values['csrf_token'] = token('editreview.php?id=' + review_id)
    check('edit unchanged succeeds', post('editreview.php?id=' + review_id, values).status_code == 303)
    check('edit retains old cover', get('cover.php?id=' + review_id).content == png)
    values['title'] = 'Updated review'
    check('replace cover succeeds', post('editreview.php?id=' + review_id, values, ('new.png', png, 'image/png')).status_code == 303)
    check('update persisted', 'Updated review' in get('review.php?id=' + review_id).text)
    check('delete GET is read-only', get('deletereview.php?id=' + review_id).status_code == 200 and get('review.php?id=' + review_id).status_code == 200)
    check('delete invalid CSRF rejected', post('deletereview.php?id=' + review_id, {'csrf_token': 'wrong'}).status_code == 403)
    check('delete succeeds', post('deletereview.php?id=' + review_id, {'csrf_token': values['csrf_token']}).status_code == 303)
    check('deleted review missing', get('review.php?id=' + review_id).status_code == 404)
    check('deleted cover missing', get('cover.php?id=' + review_id).status_code == 404)
    contact_csrf = token('contact.php')
    contact = {'csrf_token': contact_csrf, 'name': 'Test', 'email': 'test@example.test', 'message': 'Local test'}
    check('contact invalid email rejected', post('contact.php', dict(contact, email='bad\r\nBcc: victim@example.test')).status_code == 422)
    if os.environ.get('BOOKBLOG_MAIL_ENABLED') == '1':
        check('configured contact accepted by local SMTP', post('contact.php', contact).status_code == 303)
    elif os.environ.get('BOOKBLOG_EXPECT_MAIL_DISABLED') == '1':
        check('contact missing config reports failure', post('contact.php', contact).status_code == 503)
finally:
    output = Path(__file__).resolve().parents[1] / 'var/evidence'
    output.mkdir(parents=True, exist_ok=True)
    (output / 'integration.json').write_text(json.dumps(results, indent=2), encoding='utf-8')
    print(f'{sum(row["pass"] for row in results)}/{len(results)} integration checks passed')
