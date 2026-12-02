<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Wellness;

class EvolucaoController
{
    public function index(): void
    {
        $user = require_user_id();
        render_view('evolucao/index', [
            'title' => 'Minha evolução', 'progress' => Wellness::progress($user), 'chartRoute' => 'evolucao',
        ]);
    }
}
