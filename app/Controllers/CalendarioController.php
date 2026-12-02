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

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_post();
            $intent = get_text($_POST, 'acao');
            $cups = filter_var(get_text($_POST, 'copos'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);
            $habit = get_id($_POST, 'habito');
            $done = get_text($_POST, 'concluido');
            if (routine_date(get_text($_GET, 'data')) && $day <= $today) {
                if ($intent === 'habito' && in_array($habit, array_map('intval', array_column($habits, 'id')), true) && in_array($done, ['0', '1'], true)) {
                    Wellness::setHabit($user, $habit, $date, $done === '1');
                    routine_message('calendario', 'Hábitos do dia atualizados.');
                    redirect('calendario?data=' . $date);
                }
                if ($intent === 'agua' && $cups !== false) {
                    Wellness::setCups($user, $date, $cups);
                    routine_message('calendario', 'Hidratação atualizada.');
                    redirect('calendario?data=' . $date);
                }
            }
            http_response_code(422);
            $error = 'Confira o dia e o registro informado. Para água, informe de 0 a 99 copos.';
        }

        $activity = Wellness::activity($user, $first->format('Y-m-d'), $last->format('Y-m-d'));
        $completed = $activity['Hábitos concluídos'];
        $water = $activity['Copos de água'];

        render_view('calendario/index', [
            'title' => 'Calendário de hábitos', 'today' => $today, 'day' => $day, 'date' => $date,
            'first' => $first, 'last' => $last, 'completed' => $completed, 'water' => $water,
            'habits' => $habits, 'selectedHabits' => array_column(Wellness::completedHabits($user, $date), 'id'),
            'message' => routine_message('calendario'), 'error' => $error,
        ]);
    }
}
