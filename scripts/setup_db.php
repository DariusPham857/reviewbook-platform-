<?php
// CLI only. Import into an empty database; never overwrite existing tables.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../website/include/database_connection.php';
$pdo = getDatabaseConnection();
foreach (['author', 'category', 'review', 'account', 'roles'] as $table) {
    if ($pdo->query("SHOW TABLES LIKE '$table'")->fetch()) {
        fwrite(STDERR, "Existing tables found; setup cancelled.\n");
        exit(1);
    }
}
$sql = file_get_contents(__DIR__ . '/../database_bookblog.sql');
$pdo->exec($sql);
echo "Schema imported.\n";
