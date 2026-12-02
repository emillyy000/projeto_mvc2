<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Wellness;

class LembretesController
{
    public function index(): void
    {
        $user = require_user_id();
        $ready = Wellness::available('wellness_reminders');
        $id = get_id($_GET, 'editar');
        $confirm = get_id($_GET, 'excluir');
        $activeOnly = get_text($_GET, 'estado') === 'ativos';
        $form = ['title' => '', 'category' => 'agua', 'reminder_time' => '08:00', 'weekdays' => 127, 'enabled' => 1];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_post();
            if (!$ready) {
                http_response_code(503);
            } else {
                $id = get_id($_POST, 'id');
                $action = get_text($_POST, 'acao');
                if ($id && !Wellness::reminder($user, $id)) {
                    $this->notFound();
                }
                if ($id && in_array($action, ['ativar', 'pausar', 'excluir'], true)) {
                    if ($action === 'excluir') {
                        Wellness::deleteReminder($user, $id);
                    } else {
                        Wellness::enableReminder($user, $id, $action === 'ativar');
                    }
                    routine_message('lembretes', match ($action) {
                        'ativar' => 'Lembrete ativado.', 'pausar' => 'Lembrete pausado.', 'excluir' => 'Lembrete excluído.',
                    });
                    redirect($activeOnly ? 'lembretes?estado=ativos' : 'lembretes');
                }
                if ($action !== 'salvar') {
                    $this->notFound();
                }
                $form = [
                    'title' => get_text($_POST, 'title'), 'category' => get_text($_POST, 'category'),
                    'reminder_time' => get_text($_POST, 'reminder_time'), 'weekdays' => 0,
                    'enabled' => (int) (get_text($_POST, 'enabled') === '1'),
                ];
                $days = is_array($_POST['weekdays'] ?? null) ? $_POST['weekdays'] : [];
                foreach (array_keys(Wellness::DAYS) as $day) {
                    if (in_array((string) $day, $days, true)) {
                        $form['weekdays'] |= 1 << $day;
                    }
                }
                if (isset(Wellness::REMINDERS[$form['category']]) && $form['title'] !== ''
                    && mb_check_encoding($form['title'], 'UTF-8') && mb_strlen($form['title']) <= 120
                    && preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $form['reminder_time']) && $form['weekdays']) {
                    Wellness::saveReminder($user, $id, $form);
                    routine_message('lembretes', $id ? 'Lembrete atualizado.' : 'Lembrete criado.');
                    redirect($activeOnly ? 'lembretes?estado=ativos' : 'lembretes');
                }
                $error = 'Informe um nome com até 120 caracteres, uma categoria, um horário e pelo menos um dia.';
                http_response_code(422);
            }
        } elseif ($ready && $id) {
            $form = Wellness::reminder($user, $id) ?? $this->notFound();
        }

        $deleting = $ready && $confirm ? Wellness::reminder($user, $confirm) ?? $this->notFound() : null;
        render_view('lembretes/index', [
            'title' => 'Meus lembretes', 'ready' => $ready, 'id' => $id, 'form' => $form,
            'reminders' => $ready ? Wellness::reminders($user, $activeOnly) : [], 'activeOnly' => $activeOnly,
            'error' => $error, 'deleting' => $deleting, 'message' => routine_message('lembretes'),
        ]);
    }

    public function ativos(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Allow: GET');
            http_response_code(405);
            return;
        }
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $user = (int) ($_SESSION['user']['id'] ?? 0);
        if (!$user) {
            http_response_code(401);
            echo '{}';
            return;
        }
        $rows = Wellness::available('wellness_reminders') ? Wellness::reminders($user, true) : [];
        $reminders = array_map(static fn (array $item): array => [
            'id' => (int) $item['id'], 'title' => $item['title'], 'time' => substr($item['reminder_time'], 0, 5),
            'days' => (int) $item['weekdays'], 'category' => $item['category'],
        ], $rows);
        echo json_encode(['account' => $user, 'reminders' => $reminders], JSON_THROW_ON_ERROR);
    }

    private function notFound(): never
    {
        http_response_code(404);
        exit('Lembrete não encontrado.');
    }
}
