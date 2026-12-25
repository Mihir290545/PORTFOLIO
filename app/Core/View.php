<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Str;
use RuntimeException;

/**
 * Simple, secure PHP view renderer with layout support.
 */
final class View
{
    private static string $basePath = '';

    public static function setBasePath(string $viewsPath): void
    {
        self::$basePath = rtrim($viewsPath, '/\\');
    }

    public static function render(string $template, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $content = self::partial($template, $data);

        if ($layout === null) {
            return $content;
        }

        $data['content'] = $content;
        return self::partial($layout, $data);
    }

    public static function partial(string $template, array $data = []): string
    {
        $file = self::$basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $template) . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('View not found: ' . $template);
        }

        $e = static fn (?string $val): string => Str::e($val);
        extract($data, EXTR_SKIP);

        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
