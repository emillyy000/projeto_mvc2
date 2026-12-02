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
