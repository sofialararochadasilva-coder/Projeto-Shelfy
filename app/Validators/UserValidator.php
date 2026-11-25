<?php
namespace App\Validators;

class UserValidator
{
    public function validate(array $input): array
    {
        $errors = [];

        // 1. Validar o nome
        $name = $input['name'] ?? '';

        if (!is_string($name) || trim($name) === '') {
            $errors['name'] = 'Informe seu nome.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        // 2. Validar o e-mail
        $email = $input['email'] ?? '';

        if (!is_string($email)
            || strlen($email) > 150
            || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
        }

        // 3. Validar a senha
        $password = $input['password'] ?? '';

        if (!is_string($password) || strlen($password) < 8) {
            $errors['password'] = 'A senha deve ter pelo menos 8 caracteres.';
        }

        // 4. Confirmar a senha
        $confirmPassword = $input['confirm_password'] ?? '';

        if (!is_string($confirmPassword) || $confirmPassword !== $password) {
            $errors['confirm_password'] = 'As senhas não coincidem.';
        }

        return $errors;
    }
}
