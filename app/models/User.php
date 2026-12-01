
<?php

namespace App\Models;

use PDO;
use RuntimeException;

class User
{
    public static function all(): array
    {
        return Database::connect()
            ->query(
                'SELECT id, name, last_name, email, cpf, birth_date
                 FROM users ORDER BY name'
            )
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, cpf, birth_date
             FROM users WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $column = self::passwordColumn();

        $stmt = Database::connect()->prepare(
            "SELECT id, name, last_name, email,
                    `{$column}` AS password_hash
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    public static function emailExists(
        string $email,
        ?int $ignoreId = null
    ): bool {
        $sql = 'SELECT 1 FROM users WHERE email = ?';
        $params = [$email];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }

    private static function passwordColumn(): string
    {
        static $column = null;

        if ($column !== null) {
            return $column;
        }

        $columns = Database::connect()
            ->query('SHOW COLUMNS FROM `users`')
            ->fetchAll(PDO::FETCH_COLUMN);

        foreach (['password_hash', 'password', 'senha'] as $candidate) {
            if (in_array($candidate, $columns, true)) {
                $column = $candidate;
                return $column;
            }
        }

        throw new RuntimeException(
            'A tabela users precisa de uma coluna de senha.'
        );
    }

    public static function create(
        string $name,
        string $lastName,
        string $email,
        string $cpf,
        string $birth,
        string $password
    ): int {
        $column = self::passwordColumn();

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = Database::connect()->prepare(
            "INSERT INTO users
             (name, last_name, email, cpf, birth_date, `{$column}`)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $lastName,
            $email,
            $cpf,
            $birth,
            $hash
        ]);

        return (int) Database::connect()->lastInsertId();
    }
}
