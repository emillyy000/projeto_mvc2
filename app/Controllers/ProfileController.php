<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class ProfileController
{
    public function index(): void
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $user = User::find((int) $_SESSION['user']['id']);
        if (!$user) {
            unset($_SESSION['user']);
            header('Location: ' . url('auth/login'));
            exit;
        }

        $title = 'Meu perfil';
        ob_start();
        require __DIR__ . '/../Views/profile/index.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/main.php';
    }
}
