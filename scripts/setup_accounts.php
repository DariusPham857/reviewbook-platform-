<?php
// Kept for compatibility: migrate the existing account table to user management.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/migrate_user_management.php';
