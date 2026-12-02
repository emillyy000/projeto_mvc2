<?php
declare(strict_types=1);

// Evita o aviso do editor de código para a constante definida no front controller
if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}

// e(): escapa texto para HTML (previne XSS)[cite: 46]
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// url(): monta um link interno respeitando o BASE_URL[cite: 46]
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// asset(): monta o link de um arquivo estático com cache busting[cite: 46]
function asset(string $path): string
{
    $file = __DIR__ . '/../public/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : time();
    return BASE_URL . '/' . ltrim($path, '/') . '?v=' . $version;
}

// format_cpf(): formata CPF para exibição[cite: 71]
function format_cpf(?string $cpf): string
{
    $cpf = (string) $cpf;
    return strlen($cpf) === 11
        ? substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2)
        : $cpf;
}

// format_date(): formata data para o padrão brasileiro[cite: 71]
function format_date(?string $date): string
{
    $d = $date ? DateTime::createFromFormat('Y-m-d', $date) : false;
    return $d ? $d->format('d/m/Y') : '';
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function require_csrf(): void
{
    $expected = $_SESSION['csrf'] ?? '';
    $submitted = $_POST['csrf'] ?? null;

    if ($expected === '' || !is_string($submitted) || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('Token de segurança inválido. Recarregue a página e tente novamente.');
    }
}

function sign_in(int $id, string $name, string $lastName): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Falha ao renovar a sessão.');
    }

    unset($_SESSION['csrf']);
    $_SESSION['user'] = ['id' => $id, 'name' => $name, 'last_name' => $lastName];
}

function require_user_id(): int
{
    $id = (int) ($_SESSION['user']['id'] ?? 0);
    if ($id <= 0) {
        redirect('auth/login');
    }

    return $id;
}

function redirect(string $path): void
{
    $status = $_SERVER['REQUEST_METHOD'] === 'POST' ? 303 : 302;
    header('Location: ' . url($path), true, $status);
    exit;
}

function render_view(string $view, array $data): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/Views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/Views/layouts/main.php';
}

function get_text(array $source, string $key): string
{
    return is_string($source[$key] ?? null) ? trim($source[$key]) : '';
}

function get_id(array $source, string $key): int
{
    return (int) filter_var(get_text($source, $key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Método não permitido.');
    }
    require_csrf();
}

function routine_today(): DateTimeImmutable
{
    return new DateTimeImmutable('today', new DateTimeZone('America/Bahia'));
}

function routine_date(string $value, ?DateTimeImmutable $fallback = null): ?DateTimeImmutable
{
    if (!preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $value)) {
        return $fallback;
    }
    $date = routine_today()->setDate((int) substr($value, 0, 4), (int) substr($value, 5, 2), (int) substr($value, 8, 2));
    return $date->format('Y-m-d') === $value ? $date : $fallback;
}

function routine_url(string $route, array $query = []): string
{
    return url($route) . ($query ? '?' . http_build_query($query) : '');
}

function routine_message(string $area, ?string $message = null): string
{
    if ($message !== null) {
        $_SESSION['routine_messages'][$area] = $message;
        return '';
    }
    $saved = $_SESSION['routine_messages'][$area] ?? '';
    unset($_SESSION['routine_messages'][$area]);
    return $saved;
}

function wellness_nav(): array
{
    return [
        'meuPainel' => 'Meu painel', 'diario' => 'Diário alimentar', 'evolucao' => 'Minha evolução',
        'calendario' => 'Calendário de hábitos', 'lembretes' => 'Meus lembretes', 'favoritos' => 'Meus favoritos',
    ];
}

function nutri_icon(string $name): string
{
    return '<svg class="nutri-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="'
        . e(asset('img/nutriup-icons.svg') . '#i-' . $name) . '"></use></svg>';
}

function nutri_initials(array $user): string
{
    $given = mb_substr(trim($user['name'] ?? ''), 0, 1, 'UTF-8');
    $family = mb_substr(trim($user['last_name'] ?? ''), 0, 1, 'UTF-8');
    return mb_strtoupper($given . $family ?: 'NU', 'UTF-8');
}
