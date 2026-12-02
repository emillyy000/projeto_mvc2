<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\Wellness;

class ProfileController
{
    public function index(): void
    {
        $id = require_user_id();
        $user = User::find($id);
        if (!$user) {
            unset($_SESSION['user']);
            redirect('auth/login');
        }

        render_view('profile/index', [
            'title' => 'Meu perfil', 'user' => $user, 'progress' => Wellness::progress($id),
            'chartRoute' => 'profile',
        ]);
    }
}
