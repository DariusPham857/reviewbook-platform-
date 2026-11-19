<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$directory = __DIR__ . '/../var/evidence';
if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
    throw new RuntimeException('Export directory unavailable.');
}
// Credentials are read by mysqldump from its private configuration, not command arguments.
$command = [getenv('MYSQLDUMP_BIN') ?: 'mysqldump',
    '--host=' . (getenv('DB_HOST') ?: '127.0.0.1'),
    '--port=' . (getenv('DB_PORT') ?: '3306'),
    '--user=' . (getenv('DB_USERNAME') ?: 'root'),
    '--no-tablespaces', '--single-transaction',
    '--result-file=' . $directory . '/database.sql', getenv('DB_DATABASE') ?: 'bookblog_mvp'];
$process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes);
if (!is_resource($process) || proc_close($process) !== 0) {
    fwrite(STDERR, "Export failed.\n");
    exit(1);
}
echo "Exported to var/evidence/database.sql\n";
