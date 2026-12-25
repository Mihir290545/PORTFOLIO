<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;

/**
 * CSRF token generation and constant-time verification.
 */
final class CsrfService
{
    private const SESSION_KEY = '_csrf_tokens';

    public static function token(string $form = 'default'): string
    {
        $tokens = Session::get(self::SESSION_KEY, []);
        $now = time();

        if (!isset($tokens[$form]) || ($tokens[$form]['expires_at'] ?? 0) < $now) {
            $tokens[$form] = [
                'value' => bin2hex(random_bytes(32)),
                'expires_at' => $now + 7200,
            ];
            Session::set(self::SESSION_KEY, $tokens);
        }

        return $tokens[$form]['value'];
    }

    public static function verify(?string $submittedToken, string $form = 'default'): bool
    {
        if ($submittedToken === null || $submittedToken === '') {
            return false;
        }

        $tokens = Session::get(self::SESSION_KEY, []);
        if (!isset($tokens[$form])) {
            return false;
        }

        $record = $tokens[$form];
        if (($record['expires_at'] ?? 0) < time()) {
            unset($tokens[$form]);
            Session::set(self::SESSION_KEY, $tokens);
            return false;
        }

        return hash_equals((string) $record['value'], $submittedToken);
    }

    public static function field(string $form = 'default'): string
    {
        $token = htmlspecialchars(self::token($form), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf" value="' . $token . '">';
    }
}
