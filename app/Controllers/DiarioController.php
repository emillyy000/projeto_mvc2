<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Wellness;

class DiarioController
{
    public function index(): void
    {
        $user = require_user_id();
        $today = routine_today();
        $day = routine_date(get_text($_GET, 'data'), $today);
        $date = $day->format('Y-m-d');
        $id = get_id($_GET, 'editar');
        $confirm = get_id($_GET, 'excluir');
        $ready = Wellness::available('food_diary_entries');
        $error = '';
        $form = ['meal_date' => $date, 'category' => '', 'foods' => '', 'notes' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_post();
            if (!$ready) {
                http_response_code(503);
            } else {
                $id = get_id($_POST, 'id');
                $action = get_text($_POST, 'acao');
                if (($id && !Wellness::meal($user, $id)) || !in_array($action, ['salvar', 'excluir'], true)) {
                    $this->notFound();
                }
                if ($action === 'excluir') {
                    if (!$id) {
                        $this->notFound();
                    }
                    Wellness::deleteMeal($user, $id);
                    routine_message('diario', 'Refeição excluída.');
                    redirect('diario?' . http_build_query(['data' => $date]));
                }
                foreach ($form as $field => $value) {
                    $form[$field] = get_text($_POST, $field);
                }
                $mealDate = routine_date($form['meal_date']);
                if ($mealDate && $mealDate <= $today && isset(Wellness::MEALS[$form['category']])
                    && $form['foods'] !== '' && mb_check_encoding($form, 'UTF-8')
                    && mb_strlen($form['foods']) <= 2000 && mb_strlen($form['notes']) <= 1000) {
                    Wellness::saveMeal($user, $id, $form);
                    routine_message('diario', $id ? 'Refeição atualizada.' : 'Refeição registrada.');
                    redirect('diario?' . http_build_query(['data' => $form['meal_date']]));
                }
                $error = 'Confira a data, escolha uma categoria e descreva os alimentos em até 2.000 caracteres. Use até 1.000 caracteres nas observações.';
                http_response_code(422);
            }
        } elseif ($ready && $id) {
            $form = Wellness::meal($user, $id) ?? $this->notFound();
        }

        $deleting = $ready && $confirm ? Wellness::meal($user, $confirm) ?? $this->notFound() : null;
        $groups = [];
        foreach ($ready ? Wellness::meals($user, $date) : [] as $entry) {
            $groups[$entry['category']][] = $entry;
        }
        render_view('diario/index', [
            'title' => 'Diário alimentar', 'ready' => $ready, 'today' => $today, 'day' => $day,
            'date' => $date, 'id' => $id, 'form' => $form, 'groups' => $groups, 'error' => $error,
            'deleting' => $deleting, 'message' => routine_message('diario'),
        ]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        exit('Refeição não encontrada.');
    }
}
