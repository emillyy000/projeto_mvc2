<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Catalog;
use App\Models\Wellness;

class FavoritosController
{
    public function index(): void
    {
        $user = require_user_id();
        $ready = Wellness::available('wellness_favorites');
        $filter = get_text($_GET, 'tipo');
        if (!in_array($filter, ['receita', 'artigo'], true)) {
            $filter = '';
        }
        $items = [];
        foreach ($ready ? Wellness::favorites($user) : [] as $row) {
            $type = $row['item_type'];
            $key = $row['item_key'];
            $catalog = Catalog::items($type);
            if (isset($catalog[$key]) && ($filter === '' || $filter === $type)) {
                $items[] = ['type' => $type, 'key' => $key, 'item' => $catalog[$key]];
            }
        }
        render_view('favoritos/index', [
            'title' => 'Meus favoritos', 'ready' => $ready, 'filter' => $filter,
            'items' => $items, 'message' => routine_message('favoritos'),
        ]);
    }

    public function salvar(): void
    {
        $user = require_user_id();
        require_post();
        $type = get_text($_POST, 'tipo');
        $key = get_text($_POST, 'item');
        $action = get_text($_POST, 'acao');
        $origin = get_text($_POST, 'origem');
        if (!isset(Catalog::items($type)[$key]) || !in_array($action, ['guardar', 'remover'], true)) {
            http_response_code(422);
            exit('Escolha um item válido.');
        }
        if (!Wellness::available('wellness_favorites')) {
            http_response_code(503);
            exit('Os favoritos ficarão disponíveis após a atualização do banco.');
        }

        Wellness::saveFavorite($user, $type, $key, $action === 'guardar');
        $message = $action === 'guardar' ? 'Adicionado aos favoritos.' : 'Removido dos favoritos.';
        if (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: no-store');
            echo json_encode(['saved' => $action === 'guardar', 'message' => $message], JSON_THROW_ON_ERROR);
            return;
        }
        if ($origin === 'favoritos') {
            routine_message('favoritos', $message);
            $filter = get_text($_POST, 'filtro');
            redirect($filter === '' || !in_array($filter, ['receita', 'artigo'], true)
                ? 'favoritos' : 'favoritos?tipo=' . $filter);
        }
        if ($type === 'receita' && $origin === 'receitas') {
            routine_message('receitas', $message);
            $query = array_filter(['categoria' => get_text($_POST, 'categoria'), 'busca' => mb_substr(get_text($_POST, 'busca'), 0, 120)]);
            redirect('receitas' . ($query ? '?' . http_build_query($query) : ''));
        }

        routine_message($type === 'receita' ? 'receitas' : 'conteudos', $message);
        redirect(Catalog::path($type, $key));
    }
}
