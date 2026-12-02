<?php
$route = strtolower(trim($_GET['url'] ?? '', '/'));
$parts = explode('/', $route);
$current = match ($route) {
    '', 'user/index' => 'inicio',
    'user/create', 'user/store', 'auth/login', 'auth/forgot' => 'conta',
    default => $parts[0],
};
$account = $_SESSION['user'] ?? [];
$signedIn = !empty($account['id']);
$fullName = trim(($account['name'] ?? '') . ' ' . ($account['last_name'] ?? ''));
$headerAvatarUrl = null;
if ($signedIn) {
    try {
        $headerAvatarUrl = $current === 'profile'
            ? ($avatarUrl ?? null)
            : \App\Models\ProfileAvatar::url(\App\Models\User::findAvatarReference((int) $account['id']));
    } catch (PDOException $error) {
        error_log('NutriUp: não foi possível consultar a foto do cabeçalho.');
    }
}
$explore = [
    '' => ['Início', 'home', 'inicio'],
    'conteudos' => ['Conteúdos', 'book', 'conteudos'],
    'ferramentas' => ['Ferramentas', 'tool', 'ferramentas'],
    'receitas' => ['Receitas', 'chef', 'receitas'],
    'duvidas' => ['Dúvidas', 'help', 'duvidas'],
    'sobre' => ['Sobre', 'info', 'sobre'],
];
$routineIcons = ['meuPainel' => 'grid', 'diario' => 'diary', 'evolucao' => 'chart',
    'calendario' => 'calendar', 'lembretes' => 'bell', 'favoritos' => 'heart', 'profile' => 'user'];
$routine = wellness_nav() + ['profile' => 'Meu perfil'];
$pageTitle = $title ?? 'NutriUp';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FDF8F2">
    <title><?= e($current === 'inicio' ? $pageTitle : $pageTitle . ' · NutriUp') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/nutriup-marca.svg')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="page-<?= e($current) ?><?= $current === 'ferramentas' ? ' tools-layout' : '' ?>">
<a class="skip-content" href="#conteudo-principal">Pular para o conteúdo</a>
<div class="site-frame">
    <header class="site-topbar">
        <div class="site-mobile">
            <button class="icon-button" type="button" data-menu-toggle aria-controls="menu-site" aria-expanded="false" hidden>
                <?= nutri_icon('menu') ?><span class="sr-only">Abrir menu</span>
            </button>
            <?php require __DIR__ . '/../components/brand.php'; ?>
        </div>
        <div class="site-location"><a href="<?= e(url()) ?>">NutriUp</a><span aria-hidden="true">/</span><span><?= e($current === 'inicio' ? 'Início' : $pageTitle) ?></span></div>
        <div class="site-account">
            <?php if ($signedIn): ?>
                <a class="site-profile" href="<?= e(url('profile')) ?>" <?= $current === 'profile' ? 'aria-current="page"' : '' ?> aria-label="<?= e('Meu perfil — ' . $fullName) ?>">
                    <span class="site-avatar" aria-hidden="true">
                        <?= e(nutri_initials($account)) ?>
                        <img alt="" data-header-avatar<?= $headerAvatarUrl ? ' src="' . e($headerAvatarUrl) . '"' : '' ?>>
                    </span>
                    <span class="site-profile-name"><?= e($fullName ?: 'Meu perfil') ?></span>
                </a>
                <form method="post" action="<?= e(url('auth/logout')) ?>">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <button class="icon-button site-logout" type="submit" title="Sair" aria-label="Sair"><?= nutri_icon('login') ?><span>Sair</span></button>
                </form>
            <?php else: ?>
                <a class="site-login" href="<?= e(url('auth/login')) ?>">Entrar</a>
                <a class="rotina-button site-signup" href="<?= e(url('user/create')) ?>">Criar conta</a>
            <?php endif; ?>
        </div>
    </header>

    <aside class="site-sidebar" id="menu-site">
        <div class="site-sidebar-inner">
            <div class="site-sidebar-brand"><?php require __DIR__ . '/../components/brand.php'; ?></div>
            <nav aria-label="Menu principal">
                <p class="menu-heading">Explorar</p>
                <ul class="site-links">
                    <?php foreach ($explore as $path => [$text, $icon, $active]): ?>
                        <li><a href="<?= e(url($path)) ?>" <?= $current === $active ? 'aria-current="page"' : '' ?>><?= nutri_icon($icon) ?><span><?= e($text) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($signedIn): ?>
                    <p class="menu-heading">Minha rotina</p>
                    <ul class="site-links">
                        <?php foreach ($routine as $path => $text): ?>
                            <li><a href="<?= e(url($path)) ?>" <?= $current === strtolower($path) ? 'aria-current="page"' : '' ?>><?= nutri_icon($routineIcons[$path]) ?><span><?= e($text) ?></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </nav>
        </div>
    </aside>

    <main id="conteudo-principal" class="site-content" tabindex="-1"><?= $content ?? '' ?></main>

    <footer class="site-footer">
        <div class="site-footer-grid">
            <div><?php require __DIR__ . '/../components/brand.php'; ?><p>Um espaço para cuidar da sua rotina alimentar, do seu jeito.</p></div>
            <nav aria-label="Links do rodapé">
                <h2>Explorar</h2>
                <a href="<?= e(url('conteudos')) ?>">Conteúdos</a>
                <a href="<?= e(url('receitas')) ?>">Receitas</a>
                <a href="<?= e(url('duvidas')) ?>">Perguntas frequentes</a>
            </nav>
            <div>
                <h2>Equipe</h2>
                <p>Emilly Laís Nunes de Freitas<br>Sofia Santana Cruz<br>Yasmim Ramos de Souza Fernandes</p>
            </div>
        </div>
        <p class="site-footer-note">© <?= routine_today()->format('Y') ?> NutriUp. As informações do site não substituem a consulta com um nutricionista.</p>
    </footer>
</div>

<div class="site-toasts" data-toasts aria-live="polite"></div>
<?php if ($signedIn): ?>
    <aside class="rotina-alerts" data-reminders-url="<?= e(url('lembretes/ativos')) ?>" aria-live="polite" aria-label="Lembretes da rotina"></aside>
<?php endif; ?>
</body>
</html>
