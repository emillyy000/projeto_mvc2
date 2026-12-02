<?php use App\Models\Catalog; ?>
<section class="rotina-page receitas-page">
    <header class="rotina-hero">
        <div><span class="page-kicker"><?= nutri_icon('chef') ?> Na cozinha</span><h1>Receitas saudáveis</h1><p>Ideias para cozinhar com ingredientes do dia a dia.</p></div>
        <?php if (!empty($_SESSION['user']['id'])): ?><a class="rotina-button secondary" href="<?= e(url('favoritos')) ?>">♡ Meus favoritos</a><?php endif; ?>
    </header>
    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <?php if (!empty($_SESSION['user']['id']) && !$favoritesReady): require __DIR__ . '/../rotina/pending.php'; endif; ?>
    <form action="<?= e(url('receitas')) ?>" method="get" class="rotina-toolbar receitas-filter">
        <label>Buscar receita ou ingrediente <input type="search" name="busca" maxlength="120" value="<?= e($search) ?>" placeholder="Ex.: aveia, abóbora"></label>
        <label>Categoria <select name="categoria">
            <option value="">Todas</option>
            <?php foreach (Catalog::CATEGORIES as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $category === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button class="rotina-button">Buscar</button>
        <?php if ($search !== '' || $category !== ''): ?><a href="<?= e(url('receitas')) ?>">Limpar filtros</a><?php endif; ?>
    </form>
    <?php if (!$recipes): ?>
        <div class="rotina-card"><h2>Nenhuma receita encontrada</h2><p>Tente outro ingrediente ou escolha uma categoria diferente.</p></div>
    <?php endif; ?>
    <div class="rotina-grid recipes-grid">
        <?php foreach ($recipes as $key => $recipe): ?>
            <article class="rotina-card catalog-card">
                <a href="<?= e(url(Catalog::path('receita', $key))) ?>" class="catalog-image" data-recipe="<?= e($key) ?>" tabindex="-1" aria-hidden="true">
                    <img src="<?= e(asset($recipe[4])) ?>" alt="" loading="lazy">
                </a>
                <div class="catalog-body">
                    <span class="rotina-tag"><?= e(Catalog::CATEGORIES[$recipe[1]]) ?></span>
                    <h2><?= e($recipe[0]) ?></h2>
                    <p class="rotina-muted"><?= (int) $recipe[2] ?> min · <?= (int) $recipe[3] ?> <?= $recipe[3] === 1 ? 'porção' : 'porções' ?></p>
                    <a class="text-link recipe-trigger" data-recipe="<?= e($key) ?>" href="<?= e(url(Catalog::path('receita', $key))) ?>" aria-label="<?= e('Ver mais sobre ' . $recipe[0]) ?>">Ver mais <?= nutri_icon('arrow') ?></a>
                    <?php if ($favoritesReady):
                        $type = 'receita'; $origin = 'receitas'; $saved = !empty($savedFavorites[$type][$key]);
                        $favoriteQuery = ['categoria' => $category, 'busca' => $search];
                        require __DIR__ . '/../rotina/favorite-button.php';
                    endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <dialog class="recipe-dialog" data-recipe-dialog aria-labelledby="recipe-dialog-title">
        <div class="recipe-dialog-inner">
            <button type="button" class="icon-button recipe-close" data-recipe-close aria-label="Fechar receita"><?= nutri_icon('close') ?></button>
            <div data-recipe-content></div>
            <div data-recipe-notice class="recipe-notice" role="status"></div>
        </div>
    </dialog>
    <?php foreach ($recipes as $key => $recipe): ?>
        <template data-recipe-template="<?= e($key) ?>"><?php $inDialog = true; $favoriteQuery = ['categoria' => $category, 'busca' => $search]; require __DIR__ . '/details.php'; ?></template>
    <?php endforeach; ?>
</section>
