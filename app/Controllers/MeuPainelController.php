<?php

namespace App\Controllers;

class MeuPainelController
{
    public function index(): void
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: ' . url('auth/login'));
            exit;
        }

        $title = 'Meu painel';

        ob_start();

        require __DIR__ . '/../Views/meuPainel/index.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}