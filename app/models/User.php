<?php

namespace App\Models;

class User
{
    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, birth_date, gender, weight, height
             FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, password FROM users WHERE email = ?'
        );
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connect()->prepare('SELECT 1 FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return (bool) $stmt->fetchColumn();
    }

    public static function create(array $user, string $password): int
    {
        $db = Database::connect();
        $stmt = $db->prepare(
            'INSERT INTO users (name, last_name, email, password, birth_date, gender, weight, height, address, cpf)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $user['name'],
            $user['last_name'],
            $user['email'],
            password_hash($password, PASSWORD_DEFAULT),
            $user['birth_date'],
            $user['gender'],
            $user['weight'],
            $user['height'],
            $user['address'],
            $user['cpf'],
        ]);

        return (int) $db->lastInsertId();
    }
}
