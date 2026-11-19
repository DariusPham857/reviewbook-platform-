<?php

// Account queries use the same PDO connection as reviews.
function findAccountByEmail(PDO $pdo, string $email): array|false
{
    $query = $pdo->prepare('SELECT id, name, email, password_hash FROM account WHERE email = :email LIMIT 1');
    $query->execute(['email' => $email]);
    return $query->fetch();
}

function createAccount(PDO $pdo, string $name, string $email, string $password): void
{
    $query = $pdo->prepare('INSERT INTO account (name, email, password_hash) VALUES (:name, :email, :hash)');
    $query->execute(['name' => $name, 'email' => $email,
        'hash' => password_hash($password, PASSWORD_DEFAULT)]);
}
