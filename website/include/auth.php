<?php
// Session, login and CSRF helpers.
function startApplicationSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    $sessionDirectory = PROJECT_ROOT . '/var/sessions'; # guarantee folder(save session) exist
    if (!is_dir($sessionDirectory) && !mkdir($sessionDirectory, 0700, true) && !is_dir($sessionDirectory)) {
        throw new RuntimeException('Session storage is unavailable.');
    }
    session_save_path($sessionDirectory);
    if (!session_start()) {
        throw new RuntimeException('Could not start session.');
    }
    #checking csrf exist ? and diff null 
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); # change signal into bin2hex
    }
}

function requireCsrf(): void // no pay back any data
 // checking mã avoid hacking , if empty post 
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = inputText($_POST, 'csrf_token'); // take csrf token and save in token 
        if ($token === '' || !hash_equals($_SESSION['csrf'], $token)) 
            // in 2 case , token empty or session csrf not equal token
             {
            showError(403, 'Your form session expired. Reload the form and try again.');
        }
    }
}

function requireLogin(): void
{
    if (!isset($_SESSION['account_id'])) {
        header('Location: ' . pageUrl('login.php'), true, 303);
        exit;
    }
    $account = findAccountById(getDatabaseConnection(), (int) $_SESSION['account_id']);
    if ($account === false || !(bool) $account['is_active']) {
        unset($_SESSION['account_id'], $_SESSION['account_name'], $_SESSION['account_role']);
        session_regenerate_id(true);
        $_SESSION['notice'] = 'Your account is unavailable.';
        header('Location: ' . pageUrl('login.php'), true, 303);
        exit;
    }
    $_SESSION['account_name'] = $account['name'];
    $_SESSION['account_role'] = $account['role_name'];
}

function isAdmin(): bool
{
    return isset($_SESSION['account_role']) && $_SESSION['account_role'] === 'admin';
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        showError(403, 'Administrator access is required.');
    }
}
