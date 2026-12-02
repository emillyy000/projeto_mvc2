<form method="post" action="<?= e(url('favoritos/salvar')) ?>" class="favorite-form">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="tipo" value="<?= e($type) ?>">
    <input type="hidden" name="item" value="<?= e($key) ?>">
    <input type="hidden" name="origem" value="<?= e($origin) ?>">
    <?php foreach ($favoriteQuery ?? [] as $name => $value): ?>
        <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>">
    <?php endforeach; ?>
    <button class="rotina-button secondary favorite-button" name="acao" aria-pressed="<?= $saved ? 'true' : 'false' ?>" value="<?= $saved ? 'remover' : 'guardar' ?>">
        <span class="favorite-heart" aria-hidden="true"><?= nutri_icon('heart') ?></span>
        <span class="favorite-label"><?= $saved ? 'Remover dos favoritos' : 'Salvar nos favoritos' ?></span>
    </button>
</form>
