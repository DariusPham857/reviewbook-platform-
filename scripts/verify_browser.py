"""Browser checks with installed Chromium browsers. Saves local screenshots."""
from pathlib import Path
import json
import os
from playwright.sync_api import sync_playwright

root = Path(__file__).resolve().parents[1]
out = root / 'var/evidence'
results = []
base = os.environ.get('BOOKBLOG_URL', 'http://127.0.0.1:8071')
browsers = {
    'edge': Path('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe'),
    'chrome': Path('C:/Program Files/Google/Chrome/Application/chrome.exe'),
}
with sync_playwright() as p:
    for name, executable in browsers.items():
        if not executable.exists():
            results.append({'browser': name, 'status': 'not installed'})
            continue
        browser = p.chromium.launch(executable_path=str(executable), headless=True)
        for width in [1280, 375]:
            context = browser.new_context(viewport={'width': width, 'height': 900}, java_script_enabled=False)
            page = context.new_page()
            errors = []
            page.on('pageerror', lambda error: errors.append(str(error)))
            for route in ['model/home.php', 'model/addreview.php', 'model/contact.php']:
                response = page.goto(base + '/' + route)
                assert response.status == 200
                # evaluate remains available to the automation even with site JS disabled.
                assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
                for control in page.locator('input:not([type=hidden]), textarea, select').all():
                    identifier = control.get_attribute('id')
                    assert identifier and page.locator('label[for="' + identifier + '"]').count() == 1
                page.screenshot(path=str(out / f'{name}-{width}-{route.replace('/', '-')}.png'), full_page=True)
            page.goto(base + '/model/addreview.php')
            page.keyboard.press('Tab')
            assert page.evaluate('document.activeElement.textContent') == 'Skip to content'
            page.keyboard.press('Enter')
            page.keyboard.press('Tab')
            assert page.locator(':focus').count() == 1
            assert not errors
            results.append({'browser': name, 'width': width, 'pass': True, 'checks': '3 pages; no overflow; labels; keyboard skip/focus; JavaScript disabled'})
            context.close()
        browser.close()
    results.append({'browser': 'firefox', 'status': 'not installed; not tested'})
(out/'browser.json').write_text(json.dumps(results, indent=2), encoding='utf-8')
print(json.dumps(results, indent=2))
