<?php

namespace App\Validators;

use DateTimeImmutable;

class UserValidator
{
    public const GENDERS = ['Feminino', 'Masculino', 'Outro', 'Prefiro não informar'];

    /** @return array<string,string> */
    public function validate(array $input, string $password): array
    {
        $errors = [];

        if ($input['name'] === '' || $input['last_name'] === '') {
            $errors['name'] = 'Informe nome e sobrenome.';
        } elseif (mb_strlen($input['name']) > 150 || mb_strlen($input['last_name']) > 100) {
            $errors['name'] = 'O nome deve ter até 150 caracteres e o sobrenome, até 100.';
        }

        if (strlen($input['email']) > 150 || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido com até 150 caracteres.';
        }

        // PASSWORD_DEFAULT is currently bcrypt, which uses at most 72 bytes.
        if (mb_strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
            $errors['password'] = 'Use pelo menos 8 caracteres e no máximo 72 bytes na senha.';
        }

        $birth = $input['birth_date'];
        $date = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $birth)
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $birth)
            : false;
        if (!$date || $date->format('Y-m-d') !== $birth || $birth < '1000-01-01' || $date > new DateTimeImmutable('today')) {
            $errors['birth_date'] = 'Informe uma data de nascimento válida.';
        }

        if (!in_array($input['gender'], self::GENDERS, true)) {
            $errors['gender'] = 'Selecione uma opção de sexo.';
        }

        if (!preg_match('/\A[0-9]{1,3}(?:[.,][0-9]{1,2})?\z/', $input['weight'])
            || (float) str_replace(',', '.', $input['weight']) <= 0) {
            $errors['weight'] = 'Informe um peso entre 0,01 e 999,99 kg, com até duas casas decimais.';
        }

        if (!preg_match('/\A[0-9]{1,3}\z/', $input['height']) || (int) $input['height'] <= 0) {
            $errors['height'] = 'Informe a altura em centímetros inteiros, entre 1 e 999.';
        }

        if ($input['address'] === '' || !mb_check_encoding($input['address'], 'UTF-8') || strlen($input['address']) > 65535) {
            $errors['address'] = 'Informe um endereço válido.';
        }

        if ($input['cpf'] !== '' && !$this->validCpf($input['cpf'])) {
            $errors['cpf'] = 'Informe um CPF válido ou deixe o campo em branco.';
        }

        return $errors;
    }

    private function validCpf(string $cpf): bool
    {
        if (!preg_match('/\A(?:[0-9]{11}|[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2})\z/', $cpf)) {
            return false;
        }

        $digits = str_replace(['.', '-'], '', $cpf);
        if ($digits === str_repeat($digits[0], 11)) {
            return false;
        }

        for ($length = 9; $length <= 10; $length++) {
            $sum = 0;
            for ($i = 0; $i < $length; $i++) {
                $sum += (int) $digits[$i] * ($length + 1 - $i);
            }
            $checkDigit = ($sum * 10) % 11;
            if ($checkDigit % 10 !== (int) $digits[$length]) {
                return false;
            }
        }

        return true;
    }
}
