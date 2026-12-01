<?php

namespace App\Validators;

class UserValidator
{
    /** @return array<string,string> campo => mensagem de erro */
    public function validate(array $input): array
    {
        $errors = [];

        // Nome
        $name = trim($input['name'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Informe seu nome.';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'O nome deve ter no máximo 150 caracteres.';
        }

        // E-mail
        $email = trim($input['email'] ?? '');

        if (
            $email === ''
            || mb_strlen($email) > 150
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors['email'] = 'Informe um e-mail válido.';
        }

        // Senha
        $password = $input['password'] ?? '';

        if (!is_string($password) || strlen($password) < 8) {
            $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
        }

        return $errors;
    }
}