<section class="page-shell forgot-page">
    <div class="forgot-container">
        <?php require __DIR__ . '/../components/brand.php'; ?>
        <span class="icon-tile"><?= nutri_icon('mail') ?></span>
        <h1>Esqueceu a senha?</h1>
        <p>O envio de links de recuperação ainda está indisponível.</p>
        <a class="rotina-button secondary" href="<?= e(url('auth/login')) ?>"><?= nutri_icon('back') ?> Voltar para o login</a>
    </div>
</section>
