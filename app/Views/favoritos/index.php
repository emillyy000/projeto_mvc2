<?php
use App\Models\Catalog;

$hero = [
    'icon' => 'heart', 'label' => 'Minha coleção', 'title' => 'Meus favoritos',
    'description' => 'Receitas e leituras que você quer revisitar.', 'image' => 'refeicoes',
];
?>
<section class="rotina-page favoritos-page wellness-redesign">
    <?php require __DIR__ . '/../components/wellness-hero.php'; ?>
    <?php if (!$ready): require __DIR__ . '/../rotina/pending.php'; else: ?>
        <div class="wellness-collection-heading">
            <h2>Itens salvos</h2>
            <nav class="rotina-tabs" aria-label="Filtrar favoritos">
                <?php foreach (['' => ['Todos', 'grid'], 'receita' => ['Receitas', 'chef'], 'artigo' => ['Artigos', 'book']] as $value => [$label, $icon]): ?>
                    <a href="<?= e(routine_url('favoritos', $value === '' ? [] : ['tipo' => $value])) ?>"
                        <?= $filter === $value ? 'aria-current="page"' : '' ?>><?= nutri_icon($icon) ?> <?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
        <div class="rotina-card favorites-empty wellness-empty" data-favorites-empty tabindex="-1" <?= $items ? 'hidden' : '' ?>>
            <div class="wellness-empty-art">
                <img src="<?= e(asset('img/perfil/frutas.jpg')) ?>" alt="" width="640" height="640" loading="lazy">
                <span class="wellness-icon"><?= nutri_icon('heart') ?></span>
            </div>
            <div>
                <h3><?= e(match ($filter) {
                    'receita' => 'Nenhuma receita salva',
                    'artigo' => 'Nenhum artigo salvo',
                    default => 'Nenhum favorito por aqui',
                }) ?></h3>
                <p>Use o botão de favoritos em uma receita ou artigo para guardar o item na sua coleção.</p>
                <div class="rotina-actions">
                    <a class="rotina-button secondary" href="<?= e(url('receitas')) ?>">Explorar receitas</a>
                    <a class="rotina-button secondary" href="<?= e(url('conteudos')) ?>">Explorar artigos</a>
                </div>
            </div>
        </div>
        <div class="rotina-grid" data-favorites-grid>
            <?php foreach ($items as $row): $type = $row['type']; $key = $row['key']; $item = $row['item']; ?>
                <article class="rotina-card catalog-card">
                    <div class="catalog-image"><img src="<?= e(asset($item[$type === 'receita' ? 4 : 1])) ?>" alt="" loading="lazy"></div>
                    <div class="catalog-body">
                        <span class="rotina-tag"><?= nutri_icon($type === 'receita' ? 'chef' : 'book') ?> <?= $type === 'receita' ? 'Receita' : 'Artigo' ?></span>
                        <h3><a href="<?= e(url(Catalog::path($type, $key))) ?>"><?= e($item[0]) ?></a></h3>
                        <?php $origin = 'favoritos'; $saved = true; $favoriteQuery = ['filtro' => $filter]; require __DIR__ . '/../rotina/favorite-button.php'; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
