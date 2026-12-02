<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProfileActivity;
use App\Models\ProfileAvatar;
use App\Models\User;
use App\Models\Wellness;
use InvalidArgumentException;
use Throwable;

class ProfileController
{
    public function index(): void
    {
        $id = require_user_id();
        $user = User::findProfile($id);
        $profileCustomizationReady = User::profileCustomizationAvailable();
        if (!$user) {
            unset($_SESSION['user']);
            redirect('auth/login');
        }

        $today = routine_today();
        $day = $today->format('Y-m-d');
        $tracker = $_SESSION['water_tracker_user_' . $id] ?? [];
        $weight = (float) (($tracker['date'] ?? '') === $day ? ($tracker['weight'] ?? 0) : $user['weight']);
        $waterGoal = $weight >= 1 && $weight <= 300 ? (int) ceil($weight * 35 / 250) : 0;
        $habits = Wellness::habits();
        $activeIds = array_column($habits, 'id');
        $completedToday = Wellness::completedHabits($id, $day);

        header('Cache-Control: private, no-store');
        $deleteError = $_SESSION['profile_delete_error'] ?? '';
        unset($_SESSION['profile_delete_error']);
        render_view('profile/index', [
            'title' => 'Meu perfil',
            'user' => $user,
            'profileCustomizationReady' => $profileCustomizationReady,
            'avatarUrl' => ProfileAvatar::url($user['avatar_path']),
            'progress' => Wellness::progress($id),
            'recent' => ProfileActivity::recent($id, $today),
            'waterGoal' => $waterGoal,
            'habitGoal' => count($habits),
            'activeHabitsDone' => count(array_intersect($activeIds, array_column($completedToday, 'id'))),
            'deleteError' => is_string($deleteError) ? $deleteError : '',
        ]);
    }

    public function delete(): void
    {
        $id = require_user_id();
        require_post();

        $confirmation = $_POST['confirm_delete'] ?? null;
        $password = $_POST['current_password'] ?? null;
        if ($confirmation !== 'EXCLUIR') {
            $_SESSION['profile_delete_error'] = 'Digite EXCLUIR exatamente como aparece para confirmar.';
            redirect('profile#excluir-conta');
        }
        if (!is_string($password) || $password === '' || strlen($password) > 4096) {
            $_SESSION['profile_delete_error'] = 'Informe sua senha atual para continuar.';
            redirect('profile#excluir-conta');
        }

        try {
            $deleted = User::deleteAccount($id, $password);
        } catch (Throwable $error) {
            error_log('NutriUp exclusão de conta: ' . get_class($error) . ' em ' . basename($error->getFile()) . ':' . $error->getLine());
            $_SESSION['profile_delete_error'] = 'Não foi possível excluir a conta agora. Seus dados continuam salvos.';
            redirect('profile#excluir-conta');
        }

        if ($deleted === null) {
            $_SESSION['profile_delete_error'] = 'A senha não confere. A conta não foi excluída.';
            redirect('profile#excluir-conta');
        }

        ProfileAvatar::remove($deleted['avatar_path'] ?? null);
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
        session_destroy();
        redirect('auth/login?conta=excluida');
    }

    public function save(): void
    {
        $id = (int) ($_SESSION['user']['id'] ?? 0);
        if ($id <= 0) {
            $this->json(401, ['message' => 'Sua sessão expirou. Entre novamente para salvar o perfil.']);
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->json(405, ['message' => 'Método não permitido.']);
        }
        if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 5 * 1024 * 1024) {
            $this->json(413, ['message' => 'Envie uma imagem de até 5 MB.']);
        }
        $expected = $_SESSION['csrf'] ?? '';
        $token = $_POST['csrf'] ?? null;
        if ($expected === '' || !is_string($token) || !hash_equals($expected, $token)) {
            $this->json(403, ['message' => 'Recarregue a página e tente salvar novamente.']);
        }

        if (!User::profileCustomizationAvailable()) {
            $this->json(503, ['message' => 'A personalização de nome e foto precisa da atualização do banco de dados neste notebook.']);
        }

        $name = $_POST['display_name'] ?? null;
        if (!is_string($name) || strlen($name) > 200
            || preg_match('/\A[^\p{Cc}\p{Zl}\p{Zp}]*\z/u', $name) !== 1 || mb_strlen($name, 'UTF-8') > 50) {
            $this->json(422, ['message' => 'Use até 50 caracteres no nome de exibição.']);
        }
        $name = preg_replace('/\A\p{Zs}+|\p{Zs}+\z/u', '', $name);
        $remove = ($_POST['remove_avatar'] ?? '') === '1';
        $upload = $_FILES['avatar'] ?? null;
        $hasUpload = $upload && ($upload['error'] ?? null) !== UPLOAD_ERR_NO_FILE;
        $avatar = null;

        try {
            $user = User::findProfile($id);
            if (!$user) {
                $this->json(401, ['message' => 'Sua conta está indisponível. Entre novamente.']);
            }
            if ($hasUpload) {
                $avatar = ProfileAvatar::store($upload);
            }
            $saved = User::saveProfile($id, $name !== '' ? $name : null, $hasUpload || $remove, $avatar);
        } catch (InvalidArgumentException $error) {
            $this->json(422, ['message' => $error->getMessage()]);
        } catch (Throwable $error) {
            ProfileAvatar::remove($avatar);
            error_log('NutriUp perfil: ' . get_class($error) . ' em ' . basename($error->getFile()) . ':' . $error->getLine());
            $this->json(500, ['message' => 'Não foi possível salvar seu perfil. Tente novamente.']);
        }

        ProfileAvatar::remove($saved['replaced']);
        $this->json(200, [
            'message' => 'Seu perfil foi atualizado.',
            'displayName' => $name,
            'visibleName' => $name !== '' ? $name : $user['name'],
            'avatarUrl' => ProfileAvatar::url($saved['current']),
        ]);
    }

    public function avatar(): void
    {
        $id = (int) ($_SESSION['user']['id'] ?? 0);
        header('Cache-Control: private, no-store');
        $reference = User::findAvatarReference($id);
        $path = ProfileAvatar::path($reference);
        $mime = $reference !== null ? ProfileAvatar::mimeType($reference) : null;
        if ($path === null || $mime === null || get_text($_GET, 'v') !== $reference) {
            http_response_code(404);
            return;
        }

        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        readfile($path);
    }

    private function json(int $status, array $data): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: private, no-store');
        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
}
