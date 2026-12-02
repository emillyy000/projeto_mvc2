<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Wellness;

class CalendarioController
{
    public function index(): void
    {
        $user = require_user_id();
        $today = routine_today();
        $day = routine_date(get_text($_GET, 'data'), $today);
        $date = $day->format('Y-m-d');
        $first = $day->modify('first day of this month');
        $last = $day->modify('last day of this month');
        $error = '';
        $habits = Wellness::habits();
        $saveHabitAsJson = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_post();
            $intent = get_text($_POST, 'acao');
            $saveHabitAsJson = $intent === 'habito' && str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
            if ($saveHabitAsJson) {
                header('Content-Type: application/json; charset=UTF-8');
                header('Cache-Control: no-store');
            }
            $cups = filter_var(get_text($_POST, 'copos'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);
            $habit = get_id($_POST, 'habito');
            $done = get_text($_POST, 'concluido');
            $validDay = routine_date(get_text($_GET, 'data')) && $day <= $today;

            if ($validDay && $intent === 'habito' && in_array($habit, array_map('intval', array_column($habits, 'id')), true) && in_array($done, ['0', '1'], true)) {
                Wellness::setHabit($user, $habit, $date, $done === '1');
                if (!$saveHabitAsJson) {
                    routine_message('calendario', 'Hábitos do dia atualizados.');
                    redirect('calendario?data=' . $date);
                }
            } elseif ($validDay && $intent === 'agua' && $cups !== false) {
                Wellness::setCups($user, $date, $cups);
                routine_message('calendario', 'Hidratação atualizada.');
                redirect('calendario?data=' . $date);
            } else {
                http_response_code(422);
                $error = 'Confira o dia e o registro informado.';
                if ($saveHabitAsJson) {
                    echo json_encode(['error' => $error], JSON_THROW_ON_ERROR);
                    return;
                }
                $error .= ' Para água, informe de 0 a 99 copos.';
            }
        }

        $activity = Wellness::activity($user, $first->format('Y-m-d'), $last->format('Y-m-d'));
        $completed = $activity['Hábitos concluídos'];
        $water = $activity['Copos de água'];
        $selectedHabits = array_map('intval', array_column(Wellness::completedHabits($user, $date), 'id'));
        $habitDays = count($completed);
        $habitTotal = array_sum($completed);

        if ($saveHabitAsJson) {
            if (in_array($habit, $selectedHabits, true) !== ($done === '1')) {
                http_response_code(503);
                echo json_encode(['error' => 'Não foi possível salvar este hábito. Tente novamente.'], JSON_THROW_ON_ERROR);
                return;
            }
            echo json_encode([
                'selectedHabits' => $selectedHabits,
                'habitDays' => $habitDays,
                'habitTotal' => $habitTotal,
                'dayCount' => (int) ($completed[$date] ?? 0),
                'dayCups' => (int) ($water[$date] ?? 0),
            ], JSON_THROW_ON_ERROR);
            return;
        }

        render_view('calendario/index', [
            'title' => 'Calendário de hábitos', 'today' => $today, 'day' => $day, 'date' => $date,
            'first' => $first, 'last' => $last, 'completed' => $completed, 'water' => $water,
            'habits' => $habits, 'selectedHabits' => $selectedHabits, 'habitDays' => $habitDays, 'habitTotal' => $habitTotal,
            'message' => routine_message('calendario'), 'error' => $error,
        ]);
    }
}
