<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Structured application and security logger writing to storage/logs/.
 */
final class Logger
{
    private static string $logDir = '';

    public static function init(string $logDir): void
    {
        self::$logDir = rtrim($logDir, '/\\');
        if (!is_dir(self::$logDir)) {
            @mkdir(self::$logDir, 0750, true);
        }
    }

    public static function log(string $level, string $message, array $context = []): void
    {
        if (self::$logDir === '') {
            return;
        }

        $entry = [
            'timestamp' => date('c'),
            'level' => strtoupper($level),
            'message' => $message,
            'context' => $context,
        ];

        $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $file = self::$logDir . DIRECTORY_SEPARATOR . 'app-' . date('Y-m-d') . '.log';
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    public static function error(string $message, array $context = []): void
    {
        self::log('ERROR', $message, $context);
    }

    public static function security(string $message, array $context = []): void
    {
        self::log('SECURITY', $message, $context);
    }
}
