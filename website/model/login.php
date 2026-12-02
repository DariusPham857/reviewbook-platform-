<?php
require_once __DIR__ . '/../include/init.php';
requireMethod(['GET', 'POST']);
if (isset($_SESSION['account_id'])) {
    header('Location: ' . pageUrl('home.php'), true, 303);
    exit;
}
$email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $email = strtolower(inputText($_POST, 'email'));
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $account = filter_var($email, FILTER_VALIDATE_EMAIL)
        ? findAccountByEmail(getDatabaseConnection(), $email) : false;
    if ($account !== false && !(bool) $account['is_active']) {
        $errors['login'] = 'This account is unavailable.';
    } elseif ($account !== false && $account['login_provider'] === 'password'
        && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['account_id'] = (int) $account['id'];
        $_SESSION['account_name'] = $account['name'];
        $_SESSION['account_role'] = $account['role_name'];
        redirectTo('home.php', 'Logged in.');
    }
    if (!isset($errors['login'])) {
        $errors['login'] = 'Email or password is incorrect.';
    }
    http_response_code(422);
}
renderPage('login', 'Log in', ['errors' => $errors, 'email' => $email]);
