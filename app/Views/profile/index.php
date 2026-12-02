<?php
$nome = trim(
    ($user['name'] ?? '') . ' ' .
    ($user['last_name'] ?? '')
);

$primeiroNome = $user['name'] ?? 'Usuário';
?>

<section class="perfil-page">

    <div class="perfil-shell">

        <!-- TÍTULO SUPERIOR -->
        <div class="perfil-topline">
            ✦ SEU ESPAÇO NUTRIUP
        </div>

        <!-- BOAS-VINDAS -->
        <div class="perfil-hero">

            <div class="perfil-avatar" aria-hidden="true">
                👤
            </div>

            <div class="perfil-welcome">

                <p class="perfil-overline">
                    QUE BOM TER VOCÊ POR AQUI
                </p>

                <h1>
                    Olá, <?= e($primeiroNome) ?>!
                </h1>

                <p>
                    Esse é o seu cantinho para
                    acompanhar sua jornada
                    de bem-estar.
                </p>

            </div>

            <span class="perfil-pill">
                Minha conta
            </span>

        </div>

        <!-- CONTEÚDO DO PERFIL -->
        <div class="perfil-layout">

            <!-- INFORMAÇÕES PESSOAIS -->
            <section class="perfil-panel">

                <div class="perfil-panel-title">
                    <div>
                        <span class="perfil-overline">
                            INFORMAÇÕES PESSOAIS
                        </span>

                        <h2>Meus dados</h2>
                    </div>

                    <span class="perfil-decor">
                        ✳
                    </span>
                </div>

                <dl class="perfil-dados">

                    <div class="perfil-dado">
                        <dt>Nome completo</dt>
                        <dd><?= e($nome) ?></dd>
                    </div>

                    <div class="perfil-dado">
                        <dt>E-mail</dt>
                        <dd>
                            <?= e($user['email'] ?? '') ?>
                        </dd>
                    </div>

                    <div class="perfil-dado">
                        <dt>Data de nascimento</dt>
                        <dd>
                            <?= e(format_date(
                                $user['birth_date'] ?? null
                            )) ?>
                        </dd>
                    </div>

                    <div class="perfil-dado">
                        <dt>Sexo</dt>
                        <dd><?= e($user['gender'] ?: 'Não informado') ?></dd>
                    </div>

                    <?php if ((float) $user['weight'] > 0): ?>
                        <div class="perfil-dado">
                            <dt>Peso</dt>
                            <dd><?= number_format((float) $user['weight'], 2, ',', '.') ?> kg</dd>
                        </div>
                    <?php endif; ?>

                    <?php if ((int) $user['height'] > 0): ?>
                        <div class="perfil-dado">
                            <dt>Altura</dt>
                            <dd><?= (int) $user['height'] ?> cm</dd>
                        </div>
                    <?php endif; ?>

                </dl>

                <p class="perfil-privacy">
                    🔒 Seus dados são pessoais
                    e devem permanecer protegidos.
                </p>

            </section>

            <!-- ATALHOS -->
            <aside class="perfil-side">

                <div class="perfil-note">

                    <span class="perfil-note-icon">
                        ✷
                    </span>

                    <h2>
                        Seu cuidado,
                        no seu ritmo.
                    </h2>

                    <p>
                        Continue de onde parou
                        e explore os recursos
                        do NutriUp.
                    </p>

                    <a
                        href="<?= url('meuPainel') ?>"
                        class="perfil-primary"
                    >
                        Ir para meu painel →
                    </a>

                </div>

                <a
                    href="<?= url('conteudos') ?>"
                    class="perfil-link"
                >
                    Explorar conteúdos ↗
                </a>

                <a
                    href="<?= url('ferramentas') ?>"
                    class="perfil-link"
                >
                    Abrir ferramentas ↗
                </a>

            </aside>

        </div>

    </div>

</section>