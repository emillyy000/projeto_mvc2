<?php

namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;

class UserController
{
    public function index(): void
    {
        $this->render('user/index', [
            'title' => 'Usuários',
            'user' => User::all(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('user/index', [
            'title' => 'Usuário',
            'user' => [$user],
        ]);
    }

    public function create(): void
    {
        $this->render('user/form', [
            'title' => 'Novo usuário',
            'errors' => [],
            'old' => [],
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->checkCsrf();

        $input = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'cpf' => preg_replace(
                '/\D/',
                '',
                $_POST['cpf'] ?? ''
            ),
            'birth_date' => trim(
                $_POST['birth_date'] ?? ''
            ),
        ];

        $password = (string) (
            $_POST['password'] ?? ''
        );

        $partes = preg_split(
            '/\s+/u',
            $input['name'],
            2
        );

        $nome = $partes[0] ?? '';
        $sobrenome = $partes[1] ?? '';

        $errors = (new UserValidator())
            ->validate($input);

        if ($sobrenome === '') {
            $errors['name'] =
                'Informe nome e sobrenome.';
        }

        if (strlen($input['cpf']) !== 11) {
            $errors['cpf'] =
                'Informe um CPF com 11 dígitos.';
        }

        $data = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $input['birth_date']
        );

        if (
            !$data ||
            $data->format('Y-m-d') !== $input['birth_date'] ||
            $data > new \DateTimeImmutable('today')
        ) {
            $errors['birth_date'] =
                'Informe uma data válida.';
        }

        if (strlen($password) < 8) {
            $errors['password'] =
                'A senha precisa ter pelo menos 8 caracteres.';
        }

        if (
            !isset($errors['email']) &&
            User::emailExists($input['email'])
        ) {
            $errors['email'] =
                'Este e-mail já está cadastrado.';
        }

        if ($errors) {
            http_response_code(422);

            $this->render('user/form', [
                'title' => 'Novo usuário',
                'errors' => $errors,
                'old' => $input,
                'csrf' => $this->csrfToken(),
            ]);

            return;
        }

        $id = User::create(
            $nome,
            $sobrenome,
            $input['email'],
            $input['cpf'],
            $input['birth_date'],
            $password
        );

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $id,
            'name' => $nome,
            'last_name' => $sobrenome,
            'email' => $input['email'],
        ];

        header(
            'Location: ' . url('meuPainel')
        );

        exit;
    }

    private function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['csrf']
            ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!hash_equals(
            $_SESSION['csrf'] ?? '',
            $_POST['csrf'] ?? ''
        )) {
            http_response_code(403);
            exit('Token inválido');
        }
    }

    private function render(
        string $view,
        array $data = []
    ): void {
        $base = __DIR__ . '/../Views/';

        $renderFile = static function (
            string $__file,
            array $__data
        ): string {
            extract($__data, EXTR_SKIP);

            ob_start();

            require $__file;

            return ob_get_clean();
        };

        $content = $renderFile(
            $base . $view . '.php',
            $data
        );

        $vars = $data + [
            'content' => $content
        ];

        echo $renderFile(
            $base . 'layouts/main.php',
            $vars
        );
    }
}