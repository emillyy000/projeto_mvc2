<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function login(): void
    {
        $email = '';
        $accountDeleted = $_SERVER['REQUEST_METHOD'] === 'GET' && get_text($_GET, 'conta') === 'excluida';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_csrf();

            $emailInput = $_POST['email'] ?? '';
            $email = is_string($emailInput) ? trim($emailInput) : '';
            $password = $_POST['password'] ?? '';
            $user = strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL)
                ? User::findByEmail($email)
                : null;

            if ($user && is_string($password) && password_verify($password, $user['password'])) {
                sign_in((int) $user['id'], $user['name'], $user['last_name']);
                redirect('profile');
            }

            $error = 'E-mail ou senha incorretos.';
            http_response_code(401);
        } elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Allow: GET, POST');
            http_response_code(405);
            exit('Método não permitido');
        }

        $csrf = csrf_token();
        $title = 'Entrar';

        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Método não permitido');
        }

        require_csrf();
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
        session_destroy();

        redirect('auth/login');
    }

    public function forgot(): void
    {
        $title = 'Esqueci minha senha';

        ob_start();
        require __DIR__ . '/../Views/auth/forgot.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/main.php';
    }
}
