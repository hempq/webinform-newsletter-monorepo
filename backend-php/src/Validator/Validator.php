<?php

declare(strict_types=1);

namespace App\Validator;

class Validator
{
    private const NAME_MIN = 5;
    private const NAME_MAX = 40;

    private const ERROR_NAME_LENGTH = 'A név 5–40 karakter legyen.';
    private const ERROR_EMAIL_FORMAT = 'Érvénytelen email formátum.';

    public static function validate(array $input): array
    {
        $errors = [];

        $name = self::sanitize($input['name'] ?? '');
        $email = self::sanitize($input['email'] ?? '');

        $nameError = self::validateName($name);
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        $emailError = self::validateEmail($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        return [
            'name' => $name,
            'email' => $email,
            'errors' => $errors,
        ];
    }

    private static function sanitize(string $value): string
    {
        return trim($value);
    }

    private static function validateName(string $name): ?string
    {
        $length = strlen($name);
        if ($length < self::NAME_MIN || $length > self::NAME_MAX) {
            return self::ERROR_NAME_LENGTH;
        }
        return null;
    }

    private static function validateEmail(string $email): ?string
    {
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return self::ERROR_EMAIL_FORMAT;
        }
        return null;
    }
}
