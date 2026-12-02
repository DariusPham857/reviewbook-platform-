<?php
require_once __DIR__ . '/../include/check_session.php';
requireAdmin();
requireMethod(['GET', 'POST']);

$pdo = getDatabaseConnection();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $accountId = filter_input(INPUT_POST, 'account_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $action = inputText($_POST, 'action');
    $target = $accountId === false || $accountId === null ? false : findAccountById($pdo, $accountId);
    if ($target === false) {
        $errors['manage'] = 'User not found.';
    } elseif ((int) $target['id'] === (int) $_SESSION['account_id']) {
        $errors['manage'] = 'You cannot change your own administrator access here.';
    } elseif ($action === 'role') {
        $role = inputText($_POST, 'role');
        if (!in_array($role, ['admin', 'user'], true)) {
            $errors['manage'] = 'Choose a valid role.';
        } elseif ($target['role_name'] === 'admin' && (bool) $target['is_active']
            && $role !== 'admin' && countActiveAdmins($pdo) <= 1) {
            $errors['manage'] = 'At least one active administrator is required.';
        } else {
            updateAccountRole($pdo, (int) $target['id'], $role);
            redirectTo('users.php', 'User role updated.');
        }
    } elseif ($action === 'active') {
        $active = inputText($_POST, 'active') === '1';
        if ($target['role_name'] === 'admin' && !$active && (bool) $target['is_active'] && countActiveAdmins($pdo) <= 1) {
            $errors['manage'] = 'At least one active administrator is required.';
        } else {
            updateAccountActive($pdo, (int) $target['id'], $active);
            redirectTo('users.php', $active ? 'User activated.' : 'User suspended.');
        }
    } else {
        $errors['manage'] = 'Invalid user action.';
    }
    http_response_code(422);
}
$search = inputText($_GET, 'q');
renderPage('users', 'User management', [
    'users' => findAccounts($pdo, $search), 'roles' => findRoles($pdo), 'search' => $search, 'errors' => $errors,
]);
