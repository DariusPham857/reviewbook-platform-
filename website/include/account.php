<?php

// Account queries use the same PDO connection as reviews.
function findAccountByEmail(PDO $pdo, string $email): array|false
{
    $query = $pdo->prepare('SELECT account.id, account.name, account.email, account.password_hash,
        account.role_id, account.is_active, account.avatar, account.login_provider, roles.name AS role_name
        FROM account INNER JOIN roles ON roles.id = account.role_id
        WHERE account.email = :email LIMIT 1');
    $query->execute(['email' => $email]);
    return $query->fetch();
}

function findAccountById(PDO $pdo, int $accountId): array|false
{
    $query = $pdo->prepare('SELECT account.id, account.name, account.email, account.password_hash,
        account.role_id, account.is_active, account.avatar, account.login_provider, roles.name AS role_name
        FROM account INNER JOIN roles ON roles.id = account.role_id
        WHERE account.id = :id LIMIT 1');
    $query->execute(['id' => $accountId]);
    return $query->fetch();
}

function createAccount(PDO $pdo, string $name, string $email, string $password): void
{
    $query = $pdo->prepare('INSERT INTO account (name, email, password_hash, role_id)
        SELECT :name, :email, :hash, id FROM roles WHERE name = \'user\'');
    $query->execute(['name' => $name, 'email' => $email,
        'hash' => password_hash($password, PASSWORD_DEFAULT)]);
}

function createGoogleAccount(PDO $pdo, string $name, string $email): void
{
    $query = $pdo->prepare('INSERT INTO account (name, email, password_hash, role_id, login_provider)
        SELECT :name, :email, :hash, id, \'google\' FROM roles WHERE name = \'user\'');
    $query->execute(['name' => $name, 'email' => $email,
        'hash' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT)]);
}

function findAccounts(PDO $pdo, string $search = ''): array
{
    $sql = 'SELECT account.id, account.name, account.email, account.is_active, account.avatar,
        account.login_provider, roles.name AS role_name
        FROM account INNER JOIN roles ON roles.id = account.role_id';
    $parameters = [];
    if ($search !== '') {
        $sql .= ' WHERE account.name LIKE :search OR account.email LIKE :search';
        $parameters['search'] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY account.name, account.id';
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query->fetchAll();
}

function findRoles(PDO $pdo): array
{
    return $pdo->query('SELECT id, name FROM roles ORDER BY name')->fetchAll();
}

function updateAccountProfile(PDO $pdo, int $accountId, string $name, string $email, ?string $avatar): void
{
    $query = $pdo->prepare('UPDATE account SET name = :name, email = :email, avatar = :avatar WHERE id = :id');
    $query->execute(['name' => $name, 'email' => $email, 'avatar' => $avatar, 'id' => $accountId]);
}

function updateAccountRole(PDO $pdo, int $accountId, string $role): void
{
    $query = $pdo->prepare('UPDATE account SET role_id = (SELECT id FROM roles WHERE name = :role)
        WHERE id = :id');
    $query->execute(['role' => $role, 'id' => $accountId]);
}

function updateAccountActive(PDO $pdo, int $accountId, bool $active): void
{
    $query = $pdo->prepare('UPDATE account SET is_active = :active WHERE id = :id');
    $query->execute(['active' => $active ? 1 : 0, 'id' => $accountId]);
}

function countActiveAdmins(PDO $pdo): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM account INNER JOIN roles ON roles.id = account.role_id
        WHERE roles.name = 'admin' AND account.is_active = 1")->fetchColumn();
}

function avatarPath(string $filename): ?string
{
    if (!preg_match('/\\A[a-f0-9]{32}\\.(jpg|png|webp)\\z/', $filename)) {
        return null;
    }
    return WEBSITE_ROOT . '/asset/uploads/avatars/' . $filename;
}

function validateAvatar(array $file, array &$errors): ?string
{
    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($code === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($code !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        $errors['avatar'] = 'The avatar upload failed. Choose the file again.';
        return null;
    }
    $size = filesize($file['tmp_name']);
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($size === false || $size < 1 || $size > 2 * 1024 * 1024) {
        $errors['avatar'] = 'Choose an avatar no larger than 2 MB.';
        return null;
    }
    if (!isset($types[$type])) {
        $errors['avatar'] = 'Choose a real JPG, PNG or WebP image.';
        return null;
    }
    return $types[$type];
}

function storeAvatar(array $file, string $extension): string
{
    $directory = WEBSITE_ROOT . '/asset/uploads/avatars';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Could not create avatar storage.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], avatarPath($name))) {
        throw new RuntimeException('Could not store avatar.');
    }
    return $name;
}

function removeAvatar(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }
    $path = avatarPath($filename);
    if ($path !== null && is_file($path) && !unlink($path)) {
        error_log('Bookblog: could not remove unused avatar.');
    }
}
