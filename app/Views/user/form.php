<div class="auth-page">

    <div class="auth-image">
        <img
            src="<?= asset('img/grupos.jpg') ?>"
            alt="Alimentos"
        >
    </div>

    <div class="auth-form-area">

        <div class="auth-tabs">
            <a href="<?= url('auth/login') ?>" class="auth-tab">
                Entrar
            </a>

            <a href="<?= url('user/create') ?>" class="auth-tab active">
                Criar conta
            </a>
        </div>

        <h1>CRIE SUA CONTA</h1>
        <p class="auth-subtitle">
            Leva menos de dois minutos.
        </p>

        <form
            method="post"
            action="<?= url('user/store') ?>"
            class="auth-form"
            data-validate
        >

            <input
                type="hidden"
                name="csrf"
                value="<?= e($csrf) ?>"
            >

            <label>
                Nome completo
                <input
                    type="text"
                    name="name"
                    value="<?= e($old['name'] ?? '') ?>"
                    placeholder="Digite seu nome completo"
                    autocomplete="name"
                    required
                >
            </label>

            <?php if (isset($errors['name'])): ?>
                <p class="erro"><?= e($errors['name']) ?></p>
            <?php endif; ?>

            <label>
                E-mail
                <input
                    type="email"
                    name="email"
                    value="<?= e($old['email'] ?? '') ?>"
                    placeholder="Digite seu e-mail"
                    autocomplete="email"
                    required
                >
            </label>

            <?php if (isset($errors['email'])): ?>
                <p class="erro"><?= e($errors['email']) ?></p>
            <?php endif; ?>

            <label>
                CPF
                <input
                    type="text"
                    name="cpf"
                    inputmode="numeric"
                    maxlength="14"
                    value="<?= e($old['cpf'] ?? '') ?>"
                    placeholder="000.000.000-00"
                    required
                >
            </label>

            <?php if (isset($errors['cpf'])): ?>
                <p class="erro"><?= e($errors['cpf']) ?></p>
            <?php endif; ?>

            <label>
                Senha
                <input
                    type="password"
                    name="password"
                    placeholder="Crie uma senha"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </label>

            <?php if (isset($errors['password'])): ?>
                <p class="erro"><?= e($errors['password']) ?></p>
            <?php endif; ?>

            <div class="auth-fields-row">

                <label>
                    Nascimento
                    <input
                        type="date"
                        name="birth_date"
                        value="<?= e($old['birth_date'] ?? '') ?>"
                        required
                    >
                    <?php if (isset($errors['birth_date'])): ?>
                        <p class="erro"><?= e($errors['birth_date']) ?></p>
                    <?php endif; ?>
                </label>

                <label>
                    Sexo
                    <select name="sex">
                        <option value="">Selecione</option>
                        <option value="Feminino">Feminino</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Outro">Outro</option>
                        <option value="Prefiro não informar">
                            Prefiro não informar
                        </option>
                    </select>
                </label>

            </div>

            <div class="auth-fields-row">

                <label>
                    Peso (kg)
                    <input
                        type="number"
                        name="weight"
                        step="0.1"
                        placeholder="Ex.: 65,5"
                    >
                </label>

                <label>
                    Altura (cm)
                    <input
                        type="number"
                        name="height"
                        step="1"
                        placeholder="Ex.: 168"
                    >
                </label>

            </div>

            <label>
                Endereço
                <textarea
                    name="address"
                    rows="3"
                    placeholder="Digite seu endereço"
                ></textarea>
            </label>

            <button type="submit" class="auth-submit">
                Criar conta
            </button>

        </form>
    </div>
</div>
