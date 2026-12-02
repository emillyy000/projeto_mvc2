<?php
$birthValue = $old['birth_date'] ?? '';
$birthInputType = $birthValue !== '' && isset($errors['birth_date']) ? 'text' : 'date';
?>
<div class="auth-page">

    <div class="auth-image">
        <img
            src="<?= asset('img/receitas/bowl.jpg') ?>"
            alt="Tigela com frutas e aveia"
        >
        <p class="auth-image-caption">Um espaço para acompanhar sua rotina.</p>
    </div>

    <div class="auth-form-area">

        <?php require __DIR__ . '/../components/brand.php'; ?>
        <div class="auth-tabs">
            <a href="<?= url('auth/login') ?>" class="auth-tab">
                Entrar
            </a>

            <a href="<?= url('user/create') ?>" class="auth-tab active" aria-current="page">
                Criar conta
            </a>
        </div>

        <h1>Sua rotina começa aqui</h1>
        <p class="auth-subtitle">
            Crie sua conta para guardar seus registros.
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
                <p class="erro" role="alert"><?= e($errors['name']) ?></p>
            <?php endif; ?>

            <label>
                E-mail
                <input
                    type="email"
                    name="email"
                    value="<?= e($old['email'] ?? '') ?>"
                    placeholder="Digite seu e-mail"
                    autocomplete="email"
                    maxlength="150"
                    required
                >
            </label>

            <?php if (isset($errors['email'])): ?>
                <p class="erro" role="alert"><?= e($errors['email']) ?></p>
            <?php endif; ?>

            <label>
                CPF (opcional)
                <input
                    type="text"
                    name="cpf"
                    inputmode="numeric"
                    maxlength="14"
                    value="<?= e($old['cpf'] ?? '') ?>"
                    placeholder="000.000.000-00"
                >
            </label>

            <?php if (isset($errors['cpf'])): ?>
                <p class="erro" role="alert"><?= e($errors['cpf']) ?></p>
            <?php endif; ?>

            <label>
                Senha
                <input
                    type="password"
                    name="password" data-password
                    placeholder="Crie uma senha"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </label>

            <?php if (isset($errors['password'])): ?>
                <p class="erro" role="alert"><?= e($errors['password']) ?></p>
            <?php endif; ?>

            <div class="auth-fields-row">

                <label>
                    Nascimento
                    <input
                        type="<?= $birthInputType ?>"
                        name="birth_date"
                        value="<?= e($birthValue) ?>"
                        min="1000-01-01"
                        max="<?= date('Y-m-d') ?>"
                        required
                    >
                    <?php if (isset($errors['birth_date'])): ?>
                        <p class="erro" role="alert"><?= e($errors['birth_date']) ?></p>
                    <?php endif; ?>
                </label>

                <label>
                    Sexo
                    <select name="gender" required>
                        <option value="">Selecione</option>
                        <?php foreach ($genders as $gender): ?>
                            <option value="<?= e($gender) ?>" <?= ($old['gender'] ?? '') === $gender ? 'selected' : '' ?>>
                                <?= e($gender) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['gender'])): ?>
                        <p class="erro" role="alert"><?= e($errors['gender']) ?></p>
                    <?php endif; ?>
                </label>

            </div>

            <div class="auth-fields-row">

                <label>
                    Peso (kg)
                    <input
                        type="text"
                        name="weight"
                        inputmode="decimal"
                        value="<?= e($old['weight'] ?? '') ?>"
                        placeholder="Ex.: 65,5"
                        required
                    >
                    <?php if (isset($errors['weight'])): ?>
                        <p class="erro" role="alert"><?= e($errors['weight']) ?></p>
                    <?php endif; ?>
                </label>

                <label>
                    Altura (cm)
                    <input
                        type="text"
                        name="height"
                        inputmode="numeric"
                        value="<?= e($old['height'] ?? '') ?>"
                        placeholder="Ex.: 168"
                        required
                    >
                    <?php if (isset($errors['height'])): ?>
                        <p class="erro" role="alert"><?= e($errors['height']) ?></p>
                    <?php endif; ?>
                </label>

            </div>

            <label>
                Endereço
                <textarea
                    name="address"
                    rows="3"
                    placeholder="Digite seu endereço"
                    autocomplete="street-address"
                    required
                ><?= e($old['address'] ?? '') ?></textarea>
            </label>
            <?php if (isset($errors['address'])): ?>
                <p class="erro" role="alert"><?= e($errors['address']) ?></p>
            <?php endif; ?>

            <button type="submit" class="auth-submit">
                Criar conta
            </button>

        </form>
    </div>
</div>
