<?php
require_once __DIR__ . '/../include/init.php';
requireMethod(['GET', 'POST']);
if (isset($_SESSION['account_id'])) {
    header('Location: ' . pageUrl('home.php'), true, 303);
    exit;
}
$name = '';
$email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $name = inputText($_POST, 'name');
    $email = strtolower(inputText($_POST, 'email'));
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if ($name === '' || mb_strlen($name) > 100) {
        $errors['name'] = 'Enter a name of up to 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Use at least 8 characters.';
    }
    if ($errors === []) {
        $pdo = getDatabaseConnection();
        try {
            createAccount($pdo, $name, $email, $password);
            redirectTo('login.php', 'Account created. Please log in.');
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                $errors['email'] = 'This email is already registered.';
            } else {
                throw $error;
            }
        }
    }
    http_response_code(422);
}
renderPage('sign_up', 'Create account', ['errors' => $errors, 'name' => $name, 'email' => $email]);
