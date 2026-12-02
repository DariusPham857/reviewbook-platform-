<?php
require_once __DIR__ . '/../include/check_session.php';
requireLogin();
requireMethod(['GET', 'POST']);

$pdo = getDatabaseConnection();
$account = findAccountById($pdo, (int) $_SESSION['account_id']);
if ($account === false) {
    showError(404, 'Account not found.');
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $name = inputText($_POST, 'name');
    $email = $account['login_provider'] === 'google' ? $account['email'] : strtolower(inputText($_POST, 'email'));
    if ($name === '' || mb_strlen($name) > 100) {
        $errors['name'] = 'Enter a name of up to 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors['email'] = 'Enter a valid email address.';
    }
    $file = is_array($_FILES['avatar'] ?? null) ? $_FILES['avatar'] : [];
    $extension = validateAvatar($file, $errors);
    if ($errors === []) {
        $newAvatar = null;
        try {
            if ($extension !== null) {
                $newAvatar = storeAvatar($file, $extension);
            }
            updateAccountProfile($pdo, (int) $account['id'], $name, $email, $newAvatar ?? $account['avatar']);
            if ($newAvatar !== null) {
                removeAvatar($account['avatar']);
            }
            $_SESSION['account_name'] = $name;
            redirectTo('profile.php', 'Profile updated.');
        } catch (PDOException $error) {
            if ($newAvatar !== null) {
                removeAvatar($newAvatar);
            }
            $errors['email'] = $error->getCode() === '23000'
                ? 'This email is already registered.' : 'Could not update your profile. Please try again.';
        } catch (Throwable $error) {
            if ($newAvatar !== null) {
                removeAvatar($newAvatar);
            }
            error_log('Bookblog profile save: ' . $error->getMessage());
            $errors['save'] = 'Could not update your profile. Please try again.';
        }
    }
    if ($errors !== []) {
        $account['name'] = $name;
        $account['email'] = $email;
        http_response_code(422);
    }
}
renderPage('profile', 'Your profile', ['account' => $account, 'errors' => $errors]);
