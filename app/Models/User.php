<?php

function findLoginUser(PDO $pdo, string $email): array|false
{
    $query = $pdo->prepare(
        'SELECT u.id, u.password_hash
         FROM users u
         JOIN roles r ON r.id = u.role_id
         LEFT JOIN employees e ON e.user_id = u.id
         WHERE u.email = :email AND u.is_active = 1
           AND (r.code = \'admin\' OR e.is_active = 1)'
    );
    $query->execute(['email' => $email]);
    return $query->fetch();
}

function findSessionUser(PDO $pdo, int $id): array|false
{
    // Đọc lại quyền và trạng thái, vì chúng có thể thay đổi sau khi đăng nhập.
    $query = $pdo->prepare(
        'SELECT u.name, r.code AS role, r.name AS role_name, e.store_id
         FROM users u
         JOIN roles r ON r.id = u.role_id
         LEFT JOIN employees e ON e.user_id = u.id
         WHERE u.id = :id AND u.is_active = 1
           AND (r.code = \'admin\' OR e.is_active = 1)'
    );
    $query->execute(['id' => $id]);
    return $query->fetch();
}

function updatePasswordHash(PDO $pdo, int $id, string $oldHash, string $newHash): void
{
    $query = $pdo->prepare(
        'UPDATE users SET password_hash = :hash WHERE id = :id AND password_hash = :old_hash'
    );
    $query->execute(['hash' => $newHash, 'id' => $id, 'old_hash' => $oldHash]);
}
