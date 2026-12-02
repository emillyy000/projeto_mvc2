<?php
declare(strict_types=1);

ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $error): void {
    error_log('NutriUp: ' . get_class($error) . ' in ' . basename($error->getFile()) . ':' . $error->getLine());
    http_response_code(500);
    exit('Não foi possível concluir a solicitação. Tente novamente mais tarde.');
});

if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (!session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => true,
        'cookie_secure' => $secure,
        'cookie_samesite' => 'Lax',
    ])) {
        throw new RuntimeException('Falha ao iniciar a sessão.');
    }
}
$base = dirname(dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim(str_replace('\\', '/', $base), '/'));

spl_autoload_register(function (string $class) {
    if (strpos($class, 'App\\') !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen('App\\')));
    $relative = strtr($relative, ['Models/Database' => 'models/database', 'Models/' => 'models/', 'Validators/' => 'validators/']);
    $file = __DIR__ . '/../app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/../app/helpers.php';

$path = $_GET['url'] ?? '';
if (!is_string($path)) {
    http_response_code(404);
    exit('Página não encontrada');
}

$segments = explode('/', trim($path, '/'));
$controller = 'App\\Controllers\\' . ucfirst($segments[0] ?: 'User') . 'Controller';
$method = $segments[1] ?? 'index';
$params = array_slice($segments, 2);

if (!class_exists($controller) || !is_callable([($handler = new $controller()), $method])) {
    http_response_code(404);
    exit('Página não encontrada');
}

$handler->{$method}(...$params);
