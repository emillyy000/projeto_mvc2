<article class="rotina-page receitas-page recipe-direct">
    <a class="text-link" href="<?= e(url('receitas')) ?>"><?= nutri_icon('back') ?> Todas as receitas</a>
    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <?php $inDialog = false; require __DIR__ . '/details.php'; ?>
</article>
