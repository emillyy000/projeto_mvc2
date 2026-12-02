<div class="wellness-stats">
    <?php foreach ($stats as $key => [$label, $value, $description, $icon, $image]): ?>
        <article class="wellness-stat">
            <img src="<?= e(asset('img/perfil/' . $image . '.jpg')) ?>" alt="" width="460" height="259" loading="lazy">
            <h3><?= nutri_icon($icon) ?> <?= e($label) ?></h3>
            <strong<?php if (is_string($key)): ?> data-wellness-stat="<?= e($key) ?>"<?php endif; ?>><?= $value ?></strong>
            <p><?= e($description) ?></p>
        </article>
    <?php endforeach; ?>
</div>
