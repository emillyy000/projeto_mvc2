<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Wellness;

class ConteudosController
{
    public function index(): void
    {
        $title = 'Conteúdos educativos';
        $user = (int) ($_SESSION['user']['id'] ?? 0);
        $favoritesReady = $user && Wellness::available('wellness_favorites');
        $savedFavorites = [];
        foreach ($favoritesReady ? Wellness::favorites($user) : [] as $favorite) {
            $savedFavorites[$favorite['item_type']][$favorite['item_key']] = true;
        }
        $message = routine_message('conteudos');

        ob_start();

        require __DIR__ . '/../Views/conteudos.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}