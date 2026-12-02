<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Validators\UserValidator;
use PDOException;

class UserController
{
    public function index(): void
    {
        $this->render('user/index', ['title' => 'NutriUp - Seu site de nutrição']);
    }

    public function show(string $id = ''): void
    {
        if ((string) require_user_id() !== $id) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        redirect('profile');
    }

    public function create(): void
    {
        $this->renderForm();
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Método não permitido');
        }
        require_csrf();

        $input = [];
        foreach (['name', 'email', 'cpf', 'birth_date', 'gender', 'weight', 'height', 'address'] as $field) {
            $value = $_POST[$field] ?? '';
            $input[$field] = is_string($value) ? trim($value) : '';
        }

        $password = $_POST['password'] ?? '';
        $password = is_string($password) ? $password : '';
        [$firstName, $lastName] = array_pad(preg_split('/\s+/u', $input['name'], 2) ?: [], 2, '');
        $user = array_replace($input, ['name' => $firstName, 'last_name' => $lastName]);

        $errors = (new UserValidator())->validate($user, $password);
        if (!isset($errors['email']) && User::emailExists($input['email'])) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        if ($errors) {
            $this->renderForm($input, $errors);
            return;
        }

        $user['weight'] = str_replace(',', '.', $input['weight']);
        $user['height'] = (int) $input['height'];
        $user['cpf'] = $input['cpf'] === '' ? null : str_replace(['.', '-'], '', $input['cpf']);

        try {
            $id = User::create($user, $password);
        } catch (PDOException $error) {
            // The unique index also rejects concurrent attempts after the lookup.
            if ((int) ($error->errorInfo[1] ?? 0) !== 1062) {
                throw $error;
            }

            $this->renderForm($input, ['email' => 'Este e-mail já está cadastrado.']);
            return;
        }

        sign_in($id, $firstName, $lastName);
        redirect('profile');
    }

    private function renderForm(array $old = [], array $errors = []): void
    {
        if ($errors) {
            http_response_code(422);
        }

        $this->render('user/form', [
            'title' => 'Novo usuário',
            'old' => $old,
            'errors' => $errors,
            'genders' => UserValidator::GENDERS,
            'csrf' => csrf_token(),
        ]);
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';

        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile($base . $view . '.php', $data);
        echo $renderFile($base . 'layouts/main.php', $data + ['content' => $content]);
    }
}
