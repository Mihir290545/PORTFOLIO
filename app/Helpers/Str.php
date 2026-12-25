<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * String, escaping, and formatting helpers.
 */
final class Str
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function slug(string $text): string
    {
        $slug = strtolower(trim($text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-') ?: 'item';
    }

    public static function limit(string $text, int $max = 160): string
    {
        if (mb_strlen($text, 'UTF-8') <= $max) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $max - 1, 'UTF-8')) . '…';
    }
}
