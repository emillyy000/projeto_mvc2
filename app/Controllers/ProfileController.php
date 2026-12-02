<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class ProfileController
{
    public function index(): void
    {
        $user = User::find(require_user_id());
        if (!$user) {
            unset($_SESSION['user']);
            redirect('auth/login');
        }

        $title = 'Meu perfil';
        ob_start();
        require __DIR__ . '/../Views/profile/index.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/main.php';
    }
}
