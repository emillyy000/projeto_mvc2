<?php

declare(strict_types=1);

namespace App\Models;

use PDOStatement;

class Wellness
{
    public const MEALS = [
        'cafe' => 'Café da manhã', 'lanche-manha' => 'Lanche da manhã', 'almoco' => 'Almoço',
        'lanche-tarde' => 'Lanche da tarde', 'jantar' => 'Jantar', 'ceia' => 'Ceia',
    ];
    public const REMINDERS = [
        'agua' => 'Beber água', 'refeicao' => 'Registrar refeição',
        'habitos' => 'Completar hábitos', 'personalizado' => 'Lembrete personalizado',
    ];
    public const DAYS = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
    public const MONTHS = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

    private static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function available(string $table): bool
    {
        static $available = [];
        return $available[$table] ??= (bool) self::query(
            'SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$table]
        )->fetchColumn();
    }

    public static function meals(int $user, string $date): array
    {
        return self::query('SELECT id, meal_date, category, foods, notes, created_at FROM food_diary_entries
            WHERE user_id = ? AND meal_date = ? ORDER BY category, id', [$user, $date])->fetchAll();
    }

    public static function meal(int $user, int $id): ?array
    {
        return self::query('SELECT id, meal_date, category, foods, notes FROM food_diary_entries
            WHERE user_id = ? AND id = ?', [$user, $id])->fetch() ?: null;
    }

    public static function saveMeal(int $user, int $id, array $data): void
    {
        $values = [$data['meal_date'], $data['category'], $data['foods'], $data['notes'], $user];
        if ($id) {
            self::query('UPDATE food_diary_entries SET meal_date = ?, category = ?, foods = ?, notes = ?
                WHERE user_id = ? AND id = ?', [...$values, $id]);
            return;
        }
        self::query('INSERT INTO food_diary_entries (meal_date, category, foods, notes, user_id)
            VALUES (?, ?, ?, ?, ?)', $values);
    }

    public static function deleteMeal(int $user, int $id): void
    {
        self::query('DELETE FROM food_diary_entries WHERE user_id = ? AND id = ?', [$user, $id]);
    }

    public static function habits(): array
    {
        if (!self::available('habits')) {
            return [];
        }
        return self::query("SELECT id, name, '' AS description FROM habits WHERE active = 1 ORDER BY id")->fetchAll();
    }

    public static function completedHabits(int $user, string $date): array
    {
        if (!self::available('habit_records') || !self::available('habits')) {
            return [];
        }
        return self::query('SELECT h.id, h.name FROM habit_records r JOIN habits h ON h.id = r.habit_id
            WHERE r.user_id = ? AND r.habit_date = ? AND r.completed = 1 ORDER BY h.id', [$user, $date])->fetchAll();
    }

    public static function setHabit(int $user, int $habit, string $date, bool $done): void
    {
        if (!self::available('habit_records') || !self::available('habits')) {
            return;
        }
        self::query('INSERT INTO habit_records (user_id, habit_id, habit_date, completed)
            SELECT ?, id, ?, ? FROM habits WHERE id = ? AND active = 1
            ON DUPLICATE KEY UPDATE completed = ?', [$user, $date, (int) $done, $habit, (int) $done]);
    }

    public static function cups(int $user, string $date): int
    {
        if (!self::available('hydration_records')) {
            return 0;
        }
        return (int) self::query('SELECT cups_completed FROM hydration_records WHERE user_id = ? AND record_date = ?',
            [$user, $date])->fetchColumn();
    }

    public static function setCups(int $user, string $date, int $count): void
    {
        if (!self::available('hydration_records')) {
            return;
        }
        self::query('INSERT INTO hydration_records (user_id, record_date, cups_completed) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE cups_completed = ?', [$user, $date, $count, $count]);
    }

    public static function changeCups(int $user, string $date, int $delta): void
    {
        if (!self::available('hydration_records')) {
            return;
        }
        self::query('INSERT INTO hydration_records (user_id, record_date, cups_completed) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE cups_completed = GREATEST(0, LEAST(99, COALESCE(cups_completed, 0) + ?))',
            [$user, $date, max(0, $delta), $delta]);
    }

    public static function activity(int $user, string $from, string $through): array
    {
        if (!self::available('hydration_records') || !self::available('habit_records')) {
            return [
                "Refei\u{00E7}\u{00F5}es" => [],
                "Copos de \u{00E1}gua" => [],
                "H\u{00E1}bitos conclu\u{00ED}dos" => [],
            ];
        }
        $params = [$user, $from, $through];
        $meals = self::available('food_diary_entries') ? self::query(
            'SELECT meal_date, COUNT(*) FROM food_diary_entries WHERE user_id = ? AND meal_date BETWEEN ? AND ? GROUP BY meal_date',
            $params
        )->fetchAll(\PDO::FETCH_KEY_PAIR) : [];

        return [
            'Refeições' => $meals,
            'Copos de água' => self::query(
                'SELECT record_date, cups_completed FROM hydration_records WHERE user_id = ? AND record_date BETWEEN ? AND ?',
                $params
            )->fetchAll(\PDO::FETCH_KEY_PAIR),
            'Hábitos concluídos' => self::query(
                'SELECT habit_date, COUNT(*) FROM habit_records WHERE user_id = ? AND habit_date BETWEEN ? AND ?
                AND completed = 1 GROUP BY habit_date', $params
            )->fetchAll(\PDO::FETCH_KEY_PAIR),
        ];
    }

    public static function progress(int $user): array
    {
        $today = routine_today();
        $start = $today->modify('-29 days');
        $dates = iterator_to_array(new \DatePeriod($start, new \DateInterval('P1D'), $today->modify('+1 day')));
        $series = self::activity($user, $start->format('Y-m-d'), $today->format('Y-m-d'));
        $metrics = [
            'agua' => ['Hidratação', 'Copos de água', 'ferramentas/agua', 'water'],
            'habitos' => ['Hábitos', 'Hábitos concluídos', 'calendario', 'check'],
            'refeicoes' => ['Refeições', 'Refeições', 'diario', 'diary'],
        ];
        if (!self::available('food_diary_entries')) {
            unset($metrics['refeicoes']);
        }
        foreach ($metrics as $key => [$label, $unit, $link, $icon]) {
            $metrics[$key] = [
                'label' => $label, 'unit' => $unit, 'link' => $link, 'icon' => $icon,
                'days' => array_map(static fn (\DateTimeInterface $day): array => [
                    'date' => $day,
                    'value' => (int) ($series[$unit][$day->format('Y-m-d')] ?? 0),
                ], $dates),
            ];
        }

        return $metrics;
    }

    public static function reminders(int $user, bool $activeOnly = false): array
    {
        $active = $activeOnly ? ' AND enabled = 1' : '';
        return self::query('SELECT id, category, title, reminder_time, weekdays, enabled FROM wellness_reminders
            WHERE user_id = ?' . $active . ' ORDER BY reminder_time, id', [$user])->fetchAll();
    }

    public static function reminder(int $user, int $id): ?array
    {
        return self::query('SELECT id, category, title, reminder_time, weekdays, enabled FROM wellness_reminders
            WHERE user_id = ? AND id = ?', [$user, $id])->fetch() ?: null;
    }

    public static function saveReminder(int $user, int $id, array $data): void
    {
        $values = [$data['category'], $data['title'], $data['reminder_time'], $data['weekdays'], $data['enabled'], $user];
        if ($id) {
            self::query('UPDATE wellness_reminders SET category = ?, title = ?, reminder_time = ?, weekdays = ?, enabled = ?
                WHERE user_id = ? AND id = ?', [...$values, $id]);
            return;
        }
        self::query('INSERT INTO wellness_reminders (category, title, reminder_time, weekdays, enabled, user_id)
            VALUES (?, ?, ?, ?, ?, ?)', $values);
    }

    public static function enableReminder(int $user, int $id, bool $enabled): void
    {
        self::query('UPDATE wellness_reminders SET enabled = ? WHERE user_id = ? AND id = ?', [(int) $enabled, $user, $id]);
    }

    public static function deleteReminder(int $user, int $id): void
    {
        self::query('DELETE FROM wellness_reminders WHERE user_id = ? AND id = ?', [$user, $id]);
    }

    public static function favorites(int $user): array
    {
        return self::query('SELECT item_type, item_key, created_at FROM wellness_favorites
            WHERE user_id = ? ORDER BY created_at DESC, item_type, item_key', [$user])->fetchAll();
    }

    public static function saveFavorite(int $user, string $type, string $key, bool $save): void
    {
        if ($save) {
            self::query('INSERT INTO wellness_favorites (user_id, item_type, item_key) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE item_key = item_key', [$user, $type, $key]);
            return;
        }
        self::query('DELETE FROM wellness_favorites WHERE user_id = ? AND item_type = ? AND item_key = ?', [$user, $type, $key]);
    }
}
