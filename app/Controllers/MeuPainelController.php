<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Catalog;
use App\Models\Wellness;
use App\Models\User;
use DateTimeImmutable;

class MeuPainelController
{
    public function index(): void
    {
        $user = require_user_id();
        $today = routine_today();
        $date = $today->format('Y-m-d');
        $tracker = $_SESSION['water_tracker_user_' . $user] ?? [];
        $weight = (float) (($tracker['date'] ?? '') === $date ? $tracker['weight'] : (User::find($user)['weight'] ?? 0));
        $cupGoal = $weight >= 1 && $weight <= 300 ? (int) ceil($weight * 35 / 250) : 0;
        $diaryReady = Wellness::available('food_diary_entries');
        $remindersReady = Wellness::available('wellness_reminders');
        $favoritesReady = Wellness::available('wellness_favorites');
        $favoriteRecipes = [];
        $recipes = Catalog::recipes();
        foreach ($favoritesReady ? Wellness::favorites($user) : [] as $row) {
            if ($row['item_type'] === 'receita' && isset($recipes[$row['item_key']])) {
                $favoriteRecipes[$row['item_key']] = $recipes[$row['item_key']][0];
            }
        }

        $activity = Wellness::activity($user, $today->modify('-6 days')->format('Y-m-d'), $date);
        $byDate = [];
        foreach ($activity as $label => $counts) {
            foreach (array_filter($counts) as $day => $count) {
                $byDate[$day][$label] = $count;
            }
        }
        krsort($byDate);

        $upcoming = [];
        $now = new DateTimeImmutable('now', $today->getTimezone());
        foreach ($remindersReady ? Wellness::reminders($user, true) : [] as $reminder) {
            for ($offset = 0; $offset <= 7; $offset++) {
                $day = $today->modify('+' . $offset . ' days');
                $when = new DateTimeImmutable($day->format('Y-m-d') . ' ' . $reminder['reminder_time'], $today->getTimezone());
                if ($when >= $now && ($reminder['weekdays'] & (1 << ((int) $day->format('N') - 1)))) {
                    $upcoming[] = ['at' => $when, 'title' => $reminder['title']];
                    break;
                }
            }
        }
        usort($upcoming, static fn (array $first, array $second): int => $first['at'] <=> $second['at']);
        render_view('meuPainel/index', [
            'title' => 'Meu painel', 'date' => $date, 'today' => $today, 'diaryReady' => $diaryReady,
            'remindersReady' => $remindersReady, 'favoritesReady' => $favoritesReady,
            'meals' => $diaryReady ? Wellness::meals($user, $date) : [],
            'habits' => Wellness::completedHabits($user, $date), 'habitOptions' => Wellness::habits(),
            'cups' => (int) ($activity['Copos de água'][$date] ?? 0), 'cupGoal' => $cupGoal,
            'upcoming' => array_slice($upcoming, 0, 3), 'favoriteRecipes' => array_slice($favoriteRecipes, 0, 3, true),
            'byDate' => $byDate,
        ]);
    }
}
