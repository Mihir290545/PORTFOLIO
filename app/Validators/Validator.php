<?php

declare(strict_types=1);

namespace App\Validators;

/**
 * Reusable server-side input validator.
 */
final class Validator
{
    public static function contact(array $input): array
    {
        $errors = [];

        $name = trim((string) ($input['name'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $subject = trim((string) ($input['subject'] ?? ''));
        $message = trim((string) ($input['message'] ?? ''));

        if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors['name'] = 'Please enter your name (2 to 120 characters).';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($subject === '' || mb_strlen($subject) < 3 || mb_strlen($subject) > 200) {
            $errors['subject'] = 'Please enter a subject (3 to 200 characters).';
        }

        if ($message === '' || mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
            $errors['message'] = 'Please enter a message (10 to 5000 characters).';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => [
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message,
            ],
        ];
    }

    public static function strongPassword(string $password): ?string
    {
        if (strlen($password) < 10) {
            return 'Password must be at least 10 characters long.';
        }
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return 'Password must include uppercase, lowercase, and at least one number.';
        }
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return 'Password must include at least one special character.';
        }
        return null;
    }

    public static function validUrlOrNull(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }
}
