<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!hash_equals(
                $_SESSION['csrf'] ?? '',
                (string) ($_POST['csrf'] ?? '')
            )) {
                http_response_code(403);
                exit('Token de segurança inválido.');
            }

            $email = trim(
                (string) ($_POST['email'] ?? '')
            );

            $password = (string) (
                $_POST['password'] ?? ''
            );

            $user = filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            ) ? User::findByEmail($email) : null;

            if (
                $user &&
                is_string($user['password_hash']) &&
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => (int) $user['id'],
                    'name' => $user['name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email']
                ];

                header(
                    'Location: ' . url('meuPainel')
                );

                exit;
            }

            $error = 'E-mail ou senha incorretos.';
            http_response_code(401);

        } elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
        $csrf = $_SESSION['csrf'];

        $title = 'Entrar';

        ob_start();

        require __DIR__ . '/../Views/auth/login.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        if (!hash_equals(
            $_SESSION['csrf'] ?? '',
            (string) ($_POST['csrf'] ?? '')
        )) {
            http_response_code(403);
            exit('Token de segurança inválido.');
        }

        $_SESSION = [];

        session_regenerate_id(true);

        header(
            'Location: ' . url('auth/login')
        );

        exit;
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
