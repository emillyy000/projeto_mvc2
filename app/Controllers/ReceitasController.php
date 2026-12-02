<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Catalog;
use App\Models\Wellness;

class ReceitasController
{
    public function index(): void
    {
        $category = get_text($_GET, 'categoria');
        $search = mb_substr(get_text($_GET, 'busca'), 0, 120);
        $needle = Catalog::search($search);
        if (!isset(Catalog::CATEGORIES[$category])) {
            $category = '';
        }

        $recipes = array_filter(Catalog::recipes(), static function (array $recipe) use ($category, $needle): bool {
            return ($category === '' || $recipe[1] === $category)
                && str_contains(Catalog::search($recipe[0] . ' ' . implode(' ', $recipe[5])), $needle);
        });
        render_view('receitas/index', [
            'title' => 'Receitas saudáveis', 'recipes' => $recipes, 'category' => $category, 'search' => $search,
        ] + $this->favoriteState());
    }

    public function ver(string $key = ''): void
    {
        $recipe = Catalog::recipes()[$key] ?? null;
        if (!$recipe) {
            http_response_code(404);
            exit('Receita não encontrada.');
        }
        render_view('receitas/ver', [
            'title' => $recipe[0], 'recipe' => $recipe, 'key' => $key,
        ] + $this->favoriteState());
    }

    private function favoriteState(): array
    {
        $user = (int) ($_SESSION['user']['id'] ?? 0);
        $ready = $user && Wellness::available('wellness_favorites');
        $saved = [];
        foreach ($ready ? Wellness::favorites($user) : [] as $favorite) {
            $saved[$favorite['item_type']][$favorite['item_key']] = true;
        }
        return ['favoritesReady' => $ready, 'savedFavorites' => $saved, 'message' => routine_message('receitas')];
    }
}
