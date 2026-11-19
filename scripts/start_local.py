"""Start project-local phpMyAdmin/PHP using Laragon MySQL and configured mail.

Uses the installed Laragon binaries. Does not modify Laragon configuration.
Requires Python packages requests and psutil.
"""
from pathlib import Path
import json
import os
import re
import secrets
import shutil
import socket
import subprocess
import time
import psutil
import requests

root = Path(__file__).resolve().parents[1]
runtime = root / 'var'
runtime.mkdir(exist_ok=True)
php = Path('E:/laragon/bin/php/php-8.4.12-nts-Win32-vs17-x64/php.exe')
mailpit = Path('E:/laragon/bin/mailpit/1.22.3/mailpit.exe')
pma_source = Path('E:/laragon/etc/apps/phpmyadmin6')
environment = os.environ.copy()
env_file = root/'.env'
if env_file.is_file():
    for line in env_file.read_text(encoding='utf-8').splitlines():
        line = line.strip()
        if not line or line.startswith('#') or '=' not in line:
            continue
        key, value = line.split('=', 1)
        if not re.fullmatch(r'[A-Z][A-Z0-9_]*', key):
            continue
        value = value.strip()
        if len(value) >= 2 and value[0] == value[-1] and value[0] in ('"', "'"):
            value = value[1:-1]
        environment[key] = value
db_port = int(environment.get('DB_PORT', '3306'))

def listening(port):
    with socket.socket() as connection:
        connection.settimeout(1)
        return connection.connect_ex(('127.0.0.1', port)) == 0

def spawn(name, args, env=None):
    with open(runtime / (name + '.log'), 'ab') as log:
        process = subprocess.Popen([str(arg) for arg in args], env=env, stdout=log, stderr=log,
                                   creationflags=subprocess.CREATE_NO_WINDOW)
    (runtime / (name + '.pid.local')).write_text(str(process.pid))
    return process

def wait(port):
    for _ in range(30):
        if listening(port):
            return
        time.sleep(.2)
    raise RuntimeError(f'Port {port} did not become ready; inspect var logs.')

def recover_project_pid(name, port, document_root):
    """Recover a lost PID file only from a unique, exact project command line."""
    path = runtime/(name + '.pid.local')
    if path.exists() or not listening(port):
        return
    matches = []
    for process in psutil.process_iter(['pid', 'name']):
        if process.info['name'].lower() != 'php.exe':
            continue
        try:
            args = process.cmdline()
            if ('127.0.0.1:' + str(port)) in args and str(document_root) in args and str(runtime/'local-php.ini') in args:
                matches.append(process.pid)
        except psutil.Error:
            continue
    if len(matches) == 1:
        path.write_text(str(matches[0]))

if not listening(db_port):
    raise RuntimeError('Start MySQL in Laragon before launching Bookblog.')

# Reuse an installed local Mailpit only when its API identifies it.
if environment.get('MAIL_DRIVER', 'mail') == 'smtp':
    pass  # Authenticated Gmail SMTP does not need the local Mailpit service.
elif listening(8025) or listening(1025):
    info = requests.get('http://127.0.0.1:8025/api/v1/info', timeout=3)
    if not info.ok or 'Version' not in info.json() or not listening(1025):
        raise RuntimeError('Ports 8025/1025 are occupied by an unconfirmed service.')
else:
    spawn('mailpit', [mailpit, '--listen', '127.0.0.1:8025', '--smtp', '127.0.0.1:1025',
                      '--database', runtime/'mailpit.db', '--smtp-disable-rdns'])
    wait(8025)
    wait(1025)

# Copy the installed phpMyAdmin distribution, excluding its private configuration/cache.
pma = runtime/'phpmyadmin'
if not (pma/'public/index.php').is_file():
    def exclude(directory, names):
        if Path(directory) == pma_source:
            return [name for name in names if name in ('config.inc.php', 'tmp')]
        if Path(directory) == pma_source/'app':
            return ['cache'] if 'cache' in names else []
        return []
    shutil.copytree(pma_source, pma, ignore=exclude, dirs_exist_ok=True)
for directory in [runtime/'php-sessions', pma/'tmp', pma/'sessions']:
    directory.mkdir(exist_ok=True)

ini = runtime/'local-php.ini'
ini.write_text('\n'.join([
    'extension_dir="' + (php.parent/'ext').as_posix() + '"',
    *['extension=' + ext for ext in ['mysqli', 'pdo_mysql', 'mbstring', 'fileinfo', 'openssl', 'sodium', 'gd', 'zip', 'intl']],
    'date.timezone=Asia/Ho_Chi_Minh', 'display_errors=Off', 'log_errors=On',
    'openssl.cafile="E:/laragon/etc/ssl/cacert.pem"',
    'error_log="' + (runtime/'local-php-errors.log').as_posix() + '"',
    'session.save_path="' + (runtime/'php-sessions').as_posix() + '"',
    'session.cookie_httponly=1', 'upload_max_filesize=3M', 'post_max_size=4M',
    'SMTP=127.0.0.1', 'smtp_port=1025',
    'sendmail_from=noreply@bookblog.test', 'default_socket_timeout=5',
]), encoding='utf-8')

config = pma/'config.inc.php'
if not config.exists():
    config.write_text("<?php\n"
        + "$cfg['blowfish_secret'] = '" + secrets.token_hex(16) + "';\n"
        + "$cfg['Servers'][1] = ['verbose' => 'Bookblog local (33071)', 'auth_type' => 'cookie', "
        + "'host' => '127.0.0.1', 'port' => '33071', 'AllowNoPassword' => true, 'only_db' => ['bookblog_mvp']];\n"
        + "$cfg['TempDir'] = __DIR__ . '/tmp/';\n"
        + "$cfg['SessionSavePath'] = __DIR__ . '/sessions/';\n"
        + "$cfg['VersionCheck'] = false;\n$cfg['SendErrorReports'] = 'never';\n", encoding='utf-8')
# Keep the existing cookie secret, but update only the project server port.
config_text = config.read_text(encoding='utf-8')
config_text = re.sub(r"'port' => '[0-9]+'", "'port' => '" + str(db_port) + "'", config_text)
config_text = re.sub(r'Bookblog local \([0-9]+\)', 'Bookblog local (' + str(db_port) + ')', config_text)
config.write_text(config_text, encoding='utf-8')

recover_project_pid('phpmyadmin', 8081, pma/'public')
if listening(8081):
    pma_pid = runtime/'phpmyadmin.pid.local'
    if not pma_pid.exists():
        raise RuntimeError('Port 8081 in use by a service not managed by this launcher.')
    process = psutil.Process(int(pma_pid.read_text()))
    args = process.cmdline()
    if process.name().lower() != 'php.exe' or str(pma/'public') not in args or '127.0.0.1:8081' not in args:
        raise RuntimeError('Refusing to stop an unrecognized phpMyAdmin process.')
    process.terminate()
    process.wait(timeout=10)
spawn('phpmyadmin', [php, '-c', ini, '-S', '127.0.0.1:8081', '-t', pma/'public'])
wait(8081)

# Restart only this project's PHP process recorded by our earlier launcher.
pid_file = runtime/'php.pid.local'
recover_project_pid('php', 8071, root/'public')
recover_project_pid('php', 8071, root/'website')
if listening(8071):
    if not pid_file.exists():
        raise RuntimeError('Port 8071 in use; stop that server before running this script.')
    process = psutil.Process(int(pid_file.read_text()))
    args = process.cmdline()
    expected = {root/'router.php', root/'public/router.php', root/'website/router.php'}
    project_router = any(Path(arg).resolve() in expected for arg in args if arg.endswith('router.php'))
    if process.name().lower() != 'php.exe' or not project_router or '127.0.0.1:8071' not in args:
        raise RuntimeError('Refusing to stop a process not identified as this project server.')
    process.terminate()
    process.wait(timeout=10)

spawn('php', [php, '-c', ini, '-S', '127.0.0.1:8071', '-t', root/'website', root/'website/router.php'], environment)
wait(8071)
print(json.dumps({'app': 'http://127.0.0.1:8071/', 'phpMyAdmin': 'http://localhost:8081/',
                  'SMTP': environment.get('MAIL_HOST', '127.0.0.1') + ':' + environment.get('MAIL_PORT', '1025'),
                  'database': 'bookblog_mvp at 127.0.0.1:' + str(db_port)}, indent=2))
