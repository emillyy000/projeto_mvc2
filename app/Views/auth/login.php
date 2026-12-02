<section class="login-page">
    <div class="login-image">
        <img
            src="<?= asset('img/receitas/plate.jpg') ?>"
            alt="Prato com legumes, arroz e frango"
        >
        <p class="auth-image-caption">Cuidar de você, um dia de cada vez.</p>
    </div>

    <div class="login-container">
        <?php require __DIR__ . '/../components/brand.php'; ?>
        <div class="login-tabs">
            <a href="<?= url('auth/login') ?>" class="tab active" aria-current="page">
                Entrar
            </a>

            <a href="<?= url('user/create') ?>" class="tab">
                Criar conta
            </a>
        </div>

        <div class="login-content">
            <h1>Que bom ter você de volta</h1>
            <p>Entre para continuar de onde parou.</p>

            <?php if (!empty($accountDeleted)): ?>
                <p role="status" class="rotina-notice">Sua conta e os dados pessoais associados foram excluídos.</p>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <p role="alert" class="erro">
                    <?= e($error) ?>
                </p>
            <?php endif; ?>

            <form
                action="<?= url('auth/login') ?>"
                method="POST"
            >
                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($csrf) ?>"
                >

                <div class="form-group">
                    <label for="email">E-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        maxlength="150"
                        placeholder="Digite seu e-mail"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>

                    <input
                        type="password"
                        id="password"
                        name="password" data-password
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="forgot-password">
                    <a href="<?= url('auth/forgot') ?>">
                        Esqueci minha senha
                    </a>
                </div>

                <button
                    type="submit"
                    class="login-button"
                >
                    Entrar
                </button>
            </form>

            <p class="register-text">
                Ainda não possui conta?
                <a href="<?= url('user/create') ?>">
                    Criar conta
                </a>
            </p>
        </div>
    </div>
</section>
