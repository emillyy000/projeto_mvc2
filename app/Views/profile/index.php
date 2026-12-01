
<section class="perfil-page">
    <h1>MEU PERFIL ♡</h1>

    <div class="perfil-card">
        <h2>
            <?= e($user['name'] . ' ' . $user['last_name']) ?>
        </h2>

        <p>
            <strong>E-mail:</strong>
            <?= e($user['email']) ?>
        </p>

        <p>
            <strong>Nascimento:</strong>
            <?= e(format_date($user['birth_date'])) ?>
        </p>

        <a href="<?= url('meuPainel') ?>">
            Ir para meu painel
        </a>
    </div>
</section>