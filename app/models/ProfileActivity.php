<?php

declare(strict_types=1);

namespace App\Models;

final class ProfileActivity
{
    public static function recent(int $id, \DateTimeImmutable $today): array
    {
        $db = Database::connect();
        $sources = [
            'agua' => ['hydration_records', "SELECT record_date AS day, cups_completed AS amount,
                UNIX_TIMESTAMP(updated_at) AS recorded, '' AS label FROM hydration_records
                WHERE user_id = ? AND record_date BETWEEN ? AND ? AND cups_completed > 0"],
            'habitos' => ['habit_records', "SELECT r.habit_date AS day, 1 AS amount,
                NULL AS recorded, h.name AS label FROM habit_records r JOIN habits h ON h.id = r.habit_id
                WHERE r.user_id = ? AND r.habit_date BETWEEN ? AND ? AND r.completed = 1"],
            'refeicoes' => ['food_diary_entries', "SELECT meal_date AS day, 1 AS amount,
                UNIX_TIMESTAMP(created_at) AS recorded, category AS label FROM food_diary_entries
                WHERE user_id = ? AND meal_date BETWEEN ? AND ?"],
        ];
        $recent = [];
        $range = [$id, $today->modify('-29 days')->format('Y-m-d'), $today->format('Y-m-d')];
        foreach ($sources as $metric => [$table, $sql]) {
            if (!Wellness::available($table) || ($metric === 'habitos' && !Wellness::available('habits'))) {
                continue;
            }
            $stmt = $db->prepare($sql . ' ORDER BY day DESC, recorded DESC, label LIMIT 6');
            $stmt->execute($range);
            foreach ($stmt as $entry) {
                // A data de criação ou edição pode ser posterior ao dia anotado.
                $recorded = $entry['recorded'] !== null ? $today->setTimestamp((int) $entry['recorded']) : null;
                $entry['time'] = $recorded?->format('Y-m-d') === $entry['day'] ? $recorded->format('H:i') : '';
                $entry['metric'] = $metric;
                $recent[] = $entry;
            }
        }
        usort($recent, static fn (array $left, array $right): int =>
            [$right['day'], $right['time']] <=> [$left['day'], $left['time']]);
        return array_slice($recent, 0, 6);
    }
}
