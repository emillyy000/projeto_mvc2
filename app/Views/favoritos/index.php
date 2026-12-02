<?php use App\Models\Catalog; ?>
<section class="rotina-page favoritos-page">
    <header class="rotina-hero">
        <div><span class="page-kicker"><?= nutri_icon('heart') ?> Minha coleção</span><h1>Meus favoritos</h1><p>Receitas e leituras que você quer revisitar.</p></div>
        <span class="rotina-hero-icon" aria-hidden="true">♡</span>
    </header>
    <?php if (!$ready): require __DIR__ . '/../rotina/pending.php'; else: ?>
        <nav class="rotina-tabs" aria-label="Filtrar favoritos">
            <?php foreach (['' => 'Todos', 'receita' => 'Receitas', 'artigo' => 'Artigos'] as $value => $label): ?>
                <a href="<?= e(routine_url('favoritos', $value === '' ? [] : ['tipo' => $value])) ?>" <?= $filter === $value ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
        <div class="rotina-card favorites-empty" data-favorites-empty tabindex="-1" <?= $items ? 'hidden' : '' ?>>
                <span class="icon-tile"><?= nutri_icon('heart') ?></span><h2>Nenhum favorito por aqui</h2><p>Salve uma receita ou um artigo para encontrá-lo nesta página.</p>
                <div class="rotina-actions"><a href="<?= e(url('receitas')) ?>">Explorar receitas</a><a href="<?= e(url('conteudos')) ?>">Explorar artigos</a></div>
        </div>
        <div class="rotina-grid" data-favorites-grid>
            <?php foreach ($items as $row): $type = $row['type']; $key = $row['key']; $item = $row['item']; ?>
                <article class="rotina-card catalog-card">
                    <div class="catalog-image"><img src="<?= e(asset($item[$type === 'receita' ? 4 : 1])) ?>" alt="" loading="lazy"></div>
                    <div class="catalog-body">
                        <span class="rotina-tag"><?= $type === 'receita' ? 'Receita' : 'Artigo' ?></span>
                        <h2><a href="<?= e(url(Catalog::path($type, $key))) ?>"><?= e($item[0]) ?></a></h2>
                        <?php $origin = 'favoritos'; $saved = true; $favoriteQuery = ['filtro' => $filter]; require __DIR__ . '/../rotina/favorite-button.php'; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
