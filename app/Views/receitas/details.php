<?php use App\Models\Catalog; $sectionHeading = $inDialog ? 'h3' : 'h2'; ?>
<div class="recipe-detail-top">
    <figure><img src="<?= e(asset($recipe[4])) ?>" alt="" loading="lazy"><figcaption>Foto ilustrativa</figcaption></figure>
    <div>
        <span class="rotina-tag"><?= e(Catalog::CATEGORIES[$recipe[1]]) ?></span>
        <?php if ($inDialog): ?><h2 id="recipe-dialog-title"><?= e($recipe[0]) ?></h2><?php else: ?><h1><?= e($recipe[0]) ?></h1><?php endif; ?>
        <div class="recipe-facts">
            <span><?= nutri_icon('clock') ?> <?= (int) $recipe[2] ?> min de preparo</span>
            <span><?= nutri_icon('chef') ?> <?= (int) $recipe[3] ?> <?= $recipe[3] === 1 ? 'porção' : 'porções' ?></span>
        </div>
        <?php if ($favoritesReady):
            $type = 'receita'; $origin = $inDialog ? 'receitas' : 'detalhe'; $saved = !empty($savedFavorites[$type][$key]);
            require __DIR__ . '/../rotina/favorite-button.php';
        elseif (empty($_SESSION['user']['id'])): ?>
            <a class="text-link" href="<?= e(url('auth/login')) ?>"><?= nutri_icon('heart') ?> Entre para salvar nos favoritos</a>
        <?php else: require __DIR__ . '/../rotina/pending.php'; endif; ?>
    </div>
</div>
<div class="recipe-detail-body">
    <section class="receitas-list"><<?= $sectionHeading ?>>Ingredientes</<?= $sectionHeading ?>><ul><?php foreach ($recipe[5] as $ingredient): ?><li><?= e($ingredient) ?></li><?php endforeach; ?></ul></section>
    <section class="receitas-list"><<?= $sectionHeading ?>>Modo de preparo</<?= $sectionHeading ?>><ol><?php foreach ($recipe[6] as $step): ?><li><?= e($step) ?></li><?php endforeach; ?></ol></section>
</div>
