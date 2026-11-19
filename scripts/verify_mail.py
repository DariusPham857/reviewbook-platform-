"""Exercise native PHP mail with a loopback-only SMTP receiver; no real mail sent."""
import json
import os
from pathlib import Path
import re
import socketserver
import subprocess
import threading
import time
import requests

root = Path(__file__).resolve().parents[1]
received = []

class SMTP(socketserver.StreamRequestHandler):
    def handle(self):
        self.wfile.write(b'220 local-test ESMTP\r\n')
        while True:
            command = self.rfile.readline()
            if not command:
                return
            upper = command.upper()
            if upper.startswith(b'DATA'):
                self.wfile.write(b'354 End with dot\r\n')
                lines = []
                while True:
                    line = self.rfile.readline()
                    if line in (b'.\r\n', b''):
                        break
                    lines.append(line)
                received.append(b''.join(lines))
                self.wfile.write(b'250 Accepted\r\n')
            elif upper.startswith(b'QUIT'):
                self.wfile.write(b'221 Bye\r\n')
                return
            else:
                self.wfile.write(b'250 OK\r\n')

smtp = socketserver.TCPServer(('127.0.0.1', 25271), SMTP)
threading.Thread(target=smtp.serve_forever, daemon=True).start()
env = os.environ.copy()
env.update(MAIL_ADMIN='admin@example.test', MAIL_FROM='bookblog@example.test', MAIL_DRIVER='mail', DB_PORT='3306')
php = os.environ.get('PHP_BIN', 'E:/laragon/bin/php/php-8.4.12-nts-Win32-vs17-x64/php.exe')
log = open(root / 'var/mail-php.log', 'ab')
process = subprocess.Popen([php, '-n', '-d', 'extension_dir=' + str(Path(php).parent/'ext'), '-d', 'extension=mbstring', '-d', 'SMTP=127.0.0.1', '-d', 'smtp_port=25271', '-d', 'default_socket_timeout=2', '-S', '127.0.0.1:8072',
                            '-t', str(root/'website'), str(root/'website/router.php')], env=env, stdout=log, stderr=log,
                           creationflags=subprocess.CREATE_NO_WINDOW)
results = []
try:
    time.sleep(1)
    session = requests.Session()
    url = 'http://127.0.0.1:8072/model/contact.php'
    form = session.get(url, timeout=10)
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', form.text).group(1)
    data = {'csrf_token': csrf, 'name': 'Local integration', 'email': 'reader@example.test', 'message': 'SMTP local receipt proof'}
    response = session.post(url, data=data, allow_redirects=False, timeout=10)
    results.append({'test': 'native mail accepted and PRG', 'pass': response.status_code == 303})
    results.append({'test': 'local mailbox received actual message', 'pass': len(received) == 1 and b'SMTP local receipt proof' in received[0] and b'Reply-To: reader@example.test' in received[0]})
    results.append({'test': 'success flash displayed once', 'pass': 'mail server accepted' in session.get(url, timeout=10).text and 'mail server accepted' not in session.get(url, timeout=10).text})
    smtp.shutdown()
    smtp.server_close()
    response = session.post(url, data=data, timeout=10)
    results.append({'test': 'transport failure shown and data retained', 'pass': response.status_code == 503 and 'could not be sent' in response.text and 'SMTP local receipt proof' in response.text})
finally:
    process.terminate()
    process.wait(timeout=10)
    log.close()
    (root/'var/evidence/mail.json').write_text(json.dumps(results, indent=2), encoding='utf-8')
print(f'{sum(row["pass"] for row in results)}/{len(results)} mail checks passed')
assert len(results) == 4 and all(row['pass'] for row in results)
