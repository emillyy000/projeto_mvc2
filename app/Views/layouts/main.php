
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($title ?? 'NutriUp - Seu site de nutrição') ?></title>

    <link rel="icon" href="<?= asset('img/logo.png') ?>">
    <link rel="stylesheet" href="<?= asset('css/estilo.css') ?>">
</head>

<?php
// Identifica qual página está aberta
$urlAtual = strtolower(trim($_GET['url'] ?? '', '/'));
$currentPage = explode('/', $urlAtual)[0] ?? '';

if ($urlAtual === '' || $urlAtual === 'user/index') {
    $currentPage = 'inicio';
}

// Verifica se existe um usuário conectado
$conta = $_SESSION['user'] ?? [];
$usuarioLogado = !empty($conta['id']);
$nomeConta = trim(($conta['name'] ?? '') . ' ' . ($conta['last_name'] ?? ''));
?>

<body class="<?= $currentPage === 'ferramentas' ? 'tools-layout' : '' ?>">

    <!-- =====================================
         CABEÇALHO
    ====================================== -->

    <header class="header<?= $usuarioLogado ? ' header-authenticated' : '' ?>">

        <div class="nav-container">

            <!-- LOGO -->
            <div class="logo">
                <a href="<?= url('') ?>">
                    <img
                        src="<?= asset('img/logo_site.png') ?>"
                        alt="NutriUp Logo"
                    >
                </a>
            </div>

            <!-- MENU DE NAVEGAÇÃO -->
            <nav class="nav-links" aria-label="Menu principal">

                <a
                    href="<?= url('') ?>"
                    <?= $currentPage === 'inicio'
                        ? 'class="active" aria-current="page"'
                        : '' ?>
                >
                    Início
                </a>

                <a
                    href="<?= url('conteudos') ?>"
                    <?= $currentPage === 'conteudos'
                        ? 'class="active" aria-current="page"'
                        : '' ?>
                >
                    Conteúdos
                </a>

                <a
                    href="<?= url('ferramentas') ?>"
                    <?= $currentPage === 'ferramentas'
                        ? 'class="active" aria-current="page"'
                        : '' ?>
                >
                    Ferramentas
                </a>

                <a
                    href="<?= url('duvidas') ?>"
                    <?= $currentPage === 'duvidas'
                        ? 'class="active" aria-current="page"'
                        : '' ?>
                >
                    Dúvidas
                </a>

                <a
                    href="<?= url('sobre') ?>"
                    <?= $currentPage === 'sobre'
                        ? 'class="active" aria-current="page"'
                        : '' ?>
                >
                    Sobre
                </a>

                <!-- PAINEL: APENAS PARA USUÁRIOS LOGADOS -->
                <?php if ($usuarioLogado): ?>

                    <a
                        href="<?= url('meuPainel') ?>"
                        <?= $currentPage === 'meupainel'
                            ? 'class="active" aria-current="page"'
                            : '' ?>
                    >
                        Meu painel
                    </a>

                <?php endif; ?>

            </nav>

            <!-- =====================================
                 ÁREA DA CONTA
            ====================================== -->

            <div class="nav-auth">

                <?php if ($usuarioLogado): ?>

                    <!-- PERFIL DO USUÁRIO CONECTADO -->
                    <a
                        href="<?= url('profile') ?>"
                        class="perfil-header-link <?= $currentPage === 'profile' ? 'active' : '' ?>"
                        <?= $currentPage === 'profile' ? 'aria-current="page"' : '' ?>
                    >

                        <span class="perfil-header-avatar" aria-hidden="true">
                            👤
                        </span>

                        <span class="perfil-header-name">
                            <?= e($nomeConta ?: 'Meu perfil') ?>
                        </span>

                    </a>

                    <!-- BOTÃO DE SAIR -->
                    <form
                        method="POST"
                        action="<?= url('auth/logout') ?>"
                        class="perfil-logout-form"
                    >

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <button
                            type="submit"
                            class="perfil-logout"
                        >
                            Sair
                        </button>

                    </form>

                <?php else: ?>

                    <!-- BOTÕES PARA VISITANTES -->
                    <a href="<?= url('auth/login') ?>">
                        Entrar
                    </a>

                    <a
                        href="<?= url('user/create') ?>"
                        class="btn-dark"
                    >
                        Criar conta
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </header>

    <!-- =====================================
         CONTEÚDO PRINCIPAL
    ====================================== -->

    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- =====================================
         RODAPÉ
    ====================================== -->

    <footer class="footer">

        <div class="footer-container">

            <!-- SOBRE O NUTRIUP -->
            <div class="footer-col">

                <div class="logo">
                    <img
                        src="<?= asset('img/logo_site.png') ?>"
                        alt="NutriUp Logo"
                    >
                </div>

                <p>
                    Acompanhamento nutricional simples
                    para jovens e adultos que querem
                    viver com mais saúde.
                </p>

            </div>

            <!-- LINKS -->
            <div class="footer-col">

                <h4>NAVEGUE</h4>

                <ul>
                    <li>
                        <a href="<?= url('') ?>">
                            Início
                        </a>
                    </li>

                    <li>
                        <a href="<?= url('conteudos') ?>">
                            Conteúdos
                        </a>
                    </li>

                    <li>
                        <a href="<?= url('duvidas') ?>">
                            Perguntas frequentes
                        </a>
                    </li>

                    <?php if ($usuarioLogado): ?>

                        <li>
                            <a href="<?= url('profile') ?>">
                                Meu perfil
                            </a>
                        </li>

                    <?php else: ?>

                        <li>
                            <a href="<?= url('user/create') ?>">
                                Criar conta
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

            <!-- EQUIPE -->
            <div class="footer-col">

                <h4>EQUIPE</h4>

                <ul>
                    <li>Emilly Laís Nunes de Freitas</li>
                    <li>Sofia Santana Cruz</li>
                    <li>Yasmim Ramos de Souza Fernandes</li>
                </ul>

            </div>

        </div>

        <!-- DIREITOS AUTORAIS -->
        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?> NutriUp.
                As informações do site não substituem
                a consulta com um nutricionista.
            </p>

        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script
        src="<?= asset('js/app.js') ?>"
        defer
    ></script>

</body>
</html>
