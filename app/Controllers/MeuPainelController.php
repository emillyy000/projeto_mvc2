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

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_post();
            if (get_text($_POST, 'acao') !== 'agua') {
                http_response_code(422);
                exit('Ação inválida.');
            }
            if (!Wellness::available('hydration_records')) {
                http_response_code(503);
                if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode(['error' => 'O registro de água não está disponível agora.'], JSON_THROW_ON_ERROR);
                    return;
                }
                exit('O registro de água não está disponível agora.');
            }

            Wellness::changeCups($user, $date, 1);
            $cups = Wellness::cups($user, $date);
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                header('Content-Type: application/json; charset=UTF-8');
                header('Cache-Control: no-store');
                echo json_encode(['cups' => $cups, 'message' => 'Água registrada.'], JSON_THROW_ON_ERROR);
                return;
            }
            routine_message('painel', 'Água registrada.');
            redirect('meuPainel');
        }

        $account = User::find($user) ?? [];
        $tracker = $_SESSION['water_tracker_user_' . $user] ?? [];
        $weight = (float) (($tracker['date'] ?? '') === $date ? ($tracker['weight'] ?? 0) : ($account['weight'] ?? 0));
        $cupGoal = $weight >= 1 && $weight <= 300 ? (int) ceil($weight * 35 / 250) : 0;

        $diaryReady = Wellness::available('food_diary_entries');
        $remindersReady = Wellness::available('wellness_reminders');
        $favoritesReady = Wellness::available('wellness_favorites');
        $meals = $diaryReady ? Wellness::meals($user, $date) : [];
        $habitOptions = Wellness::habits();
        $habits = Wellness::completedHabits($user, $date);
        $completedIds = array_map('intval', array_column($habits, 'id'));

        $activity = Wellness::activity($user, $today->modify('-29 days')->format('Y-m-d'), $date);
        $byDate = [];
        foreach ($activity as $label => $counts) {
            foreach (array_filter($counts) as $day => $count) {
                $byDate[$day][$label] = (int) $count;
            }
        }
        krsort($byDate);

        $chartSeries = [];
        foreach (Wellness::progress($user) as $key => $metric) {
            $chartSeries[$key] = [
                'label' => $metric['label'],
                'unit' => $metric['unit'],
                'days' => array_map(static fn (array $point): array => [
                    'date' => $point['date']->format('Y-m-d'),
                    'label' => $point['date']->format('d/m'),
                    'value' => (int) $point['value'],
                ], $metric['days']),
            ];
        }

        $upcoming = [];
        $now = new DateTimeImmutable('now', $today->getTimezone());
        foreach ($remindersReady ? Wellness::reminders($user, true) : [] as $reminder) {
            for ($offset = 0; $offset <= 7; $offset++) {
                $day = $today->modify('+' . $offset . ' days');
                $when = new DateTimeImmutable($day->format('Y-m-d') . ' ' . $reminder['reminder_time'], $today->getTimezone());
                if ($when >= $now && ($reminder['weekdays'] & (1 << ((int) $day->format('N') - 1)))) {
                    $upcoming[] = [
                        'at' => $when,
                        'title' => $reminder['title'],
                        'category' => Wellness::REMINDERS[$reminder['category']] ?? 'Lembrete',
                    ];
                    break;
                }
            }
        }
        usort($upcoming, static fn (array $first, array $second): int => $first['at'] <=> $second['at']);

        $recipes = Catalog::recipes();
        $favoriteItems = [];
        $savedRecipeKeys = [];
        foreach ($favoritesReady ? Wellness::favorites($user) : [] as $favorite) {
            $item = Catalog::items($favorite['item_type'])[$favorite['item_key']] ?? null;
            if ($item !== null) {
                if ($favorite['item_type'] === 'receita') {
                    $savedRecipeKeys[$favorite['item_key']] = true;
                }
                $favoriteItems[] = [
                    'type' => $favorite['item_type'],
                    'key' => $favorite['item_key'],
                    'title' => $item[0],
                    'url' => Catalog::path($favorite['item_type'], $favorite['item_key']),
                    'created_at' => $favorite['created_at'],
                ];
            }
        }

        render_view('meuPainel/index', [
            'title' => 'Meu painel', 'date' => $date, 'today' => $today, 'account' => $account,
            'diaryReady' => $diaryReady, 'remindersReady' => $remindersReady, 'favoritesReady' => $favoritesReady,
            'meals' => $meals, 'habits' => $habits, 'completedIds' => $completedIds,
            'habitOptions' => $habitOptions, 'cups' => Wellness::cups($user, $date), 'cupGoal' => $cupGoal,
            'upcoming' => array_slice($upcoming, 0, 3), 'recipes' => array_slice($recipes, 0, 5, true),
            'favoriteItems' => array_slice($favoriteItems, 0, 4), 'savedRecipeKeys' => $savedRecipeKeys, 'chartSeries' => $chartSeries,
            'byDate' => array_slice($byDate, 0, 5, true), 'message' => routine_message('painel'),
        ]);
    }
}
