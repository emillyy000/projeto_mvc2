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

    public static function findProfile(int $id): ?array
    {
        $customization = self::profileCustomizationAvailable()
            ? ', display_name, avatar_path'
            : ', NULL AS display_name, NULL AS avatar_path';
        $stmt = Database::connect()->prepare(
            'SELECT id, name, last_name, email, birth_date, gender, weight, height' . $customization . '
             FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function profileCustomizationAvailable(): bool
    {
        static $available = null;
        if ($available !== null) {
            return $available;
        }

        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME IN (?, ?)');
        $stmt->execute(['users', 'display_name', 'avatar_path']);
        return $available = (int) $stmt->fetchColumn() === 2;
    }

    public static function findAvatarReference(int $id): ?string
    {
        if ($id <= 0 || !self::profileCustomizationAvailable()) {
            return null;
        }

        $stmt = Database::connect()->prepare('SELECT avatar_path FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $reference = $stmt->fetchColumn();

        return is_string($reference) ? $reference : null;
    }

    public static function saveProfile(int $id, ?string $displayName, bool $changeAvatar, ?string $avatar): array
    {
        $db = Database::connect();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT avatar_path FROM users WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if (!$row) {
                throw new \RuntimeException('Conta indisponível.');
            }

            $current = $changeAvatar ? $avatar : $row['avatar_path'];
            $stmt = $db->prepare('UPDATE users SET display_name = ?, avatar_path = ? WHERE id = ?');
            $stmt->execute([$displayName, $current, $id]);
            $db->commit();

            return ['current' => $current, 'replaced' => $changeAvatar ? $row['avatar_path'] : null];
        } catch (\Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }

    public static function deleteAccount(int $id, string $password): ?array
    {
        $db = Database::connect();
        $avatarColumn = self::profileCustomizationAvailable() ? ', avatar_path' : ', NULL AS avatar_path';
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('SELECT password' . $avatarColumn . ' FROM users WHERE id = ? FOR UPDATE');
            $stmt->execute([$id]);
            $user = $stmt->fetch();
            if (!$user || !password_verify($password, $user['password'])) {
                $db->rollBack();
                return null;
            }

            foreach (['habit_records', 'hydration_records', 'food_diary_entries', 'wellness_reminders', 'wellness_favorites'] as $table) {
                if (!Wellness::available($table)) {
                    continue;
                }
                $delete = $db->prepare('DELETE FROM ' . $table . ' WHERE user_id = ?');
                $delete->execute([$id]);
            }

            $delete = $db->prepare('DELETE FROM users WHERE id = ?');
            $delete->execute([$id]);
            if ($delete->rowCount() !== 1) {
                throw new \RuntimeException('Conta não encontrada durante a exclusão.');
            }
            $db->commit();

            return ['avatar_path' => $user['avatar_path'] ?? null];
        } catch (\Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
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
