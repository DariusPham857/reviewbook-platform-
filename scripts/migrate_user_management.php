<?php
// CLI-only migration. Existing reviews intentionally keep account_id NULL.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../website/include/database_connection.php';

function migrationColumnExists(PDO $pdo, string $table, string $column): bool
{
    $query = $pdo->prepare('SELECT COUNT(*) FROM information_schema.columns
        WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column');
    $query->execute(['table' => $table, 'column' => $column]);
    return (bool) $query->fetchColumn();
}

function migrationConstraintExists(PDO $pdo, string $table, string $constraint): bool
{
    $query = $pdo->prepare('SELECT COUNT(*) FROM information_schema.table_constraints
        WHERE table_schema = DATABASE() AND table_name = :table AND constraint_name = :constraint');
    $query->execute(['table' => $table, 'constraint' => $constraint]);
    return (bool) $query->fetchColumn();
}

try {
    $pdo = getDatabaseConnection();
} catch (PDOException $error) {
    fwrite(STDERR, "Migration failed: could not connect to the database. Start MySQL and check .env.\n");
    exit(1);
}
try {
    $pdo->exec('CREATE TABLE IF NOT EXISTS roles (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(20) NOT NULL UNIQUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    $pdo->exec("INSERT IGNORE INTO roles (name) VALUES ('admin'), ('user')");
    if (!migrationColumnExists($pdo, 'account', 'role_id')) {
        $pdo->exec('ALTER TABLE account ADD role_id INT UNSIGNED NULL');
    }
    if (!migrationColumnExists($pdo, 'account', 'is_active')) {
        $pdo->exec('ALTER TABLE account ADD is_active TINYINT(1) NOT NULL DEFAULT 1');
    }
    if (!migrationColumnExists($pdo, 'account', 'avatar')) {
        $pdo->exec('ALTER TABLE account ADD avatar VARCHAR(40) NULL');
    }
    if (!migrationColumnExists($pdo, 'account', 'login_provider')) {
        $pdo->exec("ALTER TABLE account ADD login_provider ENUM('password', 'google') NOT NULL DEFAULT 'password'");
    }
    $pdo->exec("UPDATE account SET role_id = (SELECT id FROM roles WHERE name = 'user') WHERE role_id IS NULL");
    $pdo->exec('ALTER TABLE account MODIFY role_id INT UNSIGNED NOT NULL');
    if (!migrationConstraintExists($pdo, 'account', 'account_role')) {
        $pdo->exec('ALTER TABLE account ADD CONSTRAINT account_role FOREIGN KEY (role_id) REFERENCES roles(id)');
    }
    if (!migrationColumnExists($pdo, 'review', 'account_id')) {
        $pdo->exec('ALTER TABLE review ADD account_id INT UNSIGNED NULL');
    }
    if (!migrationConstraintExists($pdo, 'review', 'review_account')) {
        $pdo->exec('ALTER TABLE review ADD CONSTRAINT review_account FOREIGN KEY (account_id) REFERENCES account(id) ON DELETE SET NULL');
    }
    $admin = $pdo->prepare("UPDATE account SET role_id = (SELECT id FROM roles WHERE name = 'admin') WHERE email = :email");
    $admin->execute(['email' => 'khanhninhkhoi@gmail.com']);
    echo "User management migration completed. Existing reviews remain unassigned.\n";
    if ($admin->rowCount() === 0) {
        echo "Register khanhninhkhoi@gmail.com, then run this script again to grant administrator access.\n";
    }
} catch (Throwable $error) {
    fwrite(STDERR, "Migration failed: " . $error->getMessage() . "\n");
    exit(1);
}
