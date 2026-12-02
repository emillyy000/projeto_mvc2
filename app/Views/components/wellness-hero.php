<header class="wellness-hero">
    <div class="wellness-hero-copy">
        <span class="wellness-hero-label"><?= nutri_icon($hero['icon']) ?> <?= e($hero['label']) ?></span>
        <h1><?= e($hero['title']) ?></h1>
        <p><?= e($hero['description']) ?></p>
        <?php if (isset($hero['action'])): ?>
            <a class="rotina-button secondary" href="<?= e($hero['action'][0]) ?>"><?= nutri_icon($hero['action'][2]) ?> <?= e($hero['action'][1]) ?></a>
        <?php endif; ?>
    </div>
    <div class="wellness-hero-art" aria-hidden="true">
        <img src="<?= e(asset('img/perfil/' . $hero['image'] . '.jpg')) ?>" alt="">
        <span><?= nutri_icon('sparkle') ?></span>
    </div>
</header>
