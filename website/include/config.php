<?php

function loadEnvironment(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;
    $file = dirname(__DIR__, 2) . '/.env';
    if (!is_file($file)) {
        return;
    }
    $preferEnvironmentFile = getenv('APP_ENV') === 'local';
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $parts[0] = trim($parts[0]);
        if (!preg_match('/\A[A-Z][A-Z0-9_]*\z/', $parts[0])) {
            continue;
        }
        [$key, $value] = $parts;
        $value = trim($value);
        if (strlen($value) >= 2 && (($value[0] === '"' && str_ends_with($value, '"'))
            || ($value[0] === "'" && str_ends_with($value, "'")))) {
            $value = substr($value, 1, -1);
        }
        // Explicit process variables take precedence, allowing isolated tests.
        $existingValue = getenv($key);
        if ($preferEnvironmentFile || $existingValue === false || trim($existingValue) === '') {
            putenv($key . '=' . $value);
        }
    }
}

loadEnvironment();

define('PROJECT_ROOT', dirname(__DIR__, 2));
define('WEBSITE_ROOT', dirname(__DIR__));
define('BASE_URL', '/' . trim(getenv('APP_BASE_URL') ?: '', '/') . ((getenv('APP_BASE_URL') ?: '') === '' ? '' : '/'));
