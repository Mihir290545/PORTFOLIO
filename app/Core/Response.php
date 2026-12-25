<?php

declare(strict_types=1);

namespace App\Core;

/**
 * HTTP Response helper with mandatory security headers.
 */
final class Response
{
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header(
            "Content-Security-Policy: default-src 'self'; " .
            "script-src 'self'; " .
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
            "font-src 'self' https://fonts.gstatic.com; " .
            "img-src 'self' data: https:; " .
            "frame-src 'self'; " .
            "object-src 'self'; " .
            "base-uri 'self'; form-action 'self';"
        );
    }

    public static function html(string $content, int $status = 200): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
        echo $content;
    }

    public static function xml(string $content, int $status = 200): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: application/xml; charset=UTF-8');
        echo $content;
    }

    public static function json(array $data, int $status = 200): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function redirect(string $url, int $status = 302): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    public static function file(string $filePath, string $downloadName, string $mimeType, bool $inline = false): void
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        self::sendSecurityHeaders();
        http_response_code(200);
        $disposition = $inline ? 'inline' : 'attachment';
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $downloadName) ?: 'document.pdf';

        header('Content-Type: ' . $mimeType);
        header('Content-Disposition: ' . $disposition . '; filename="' . $safeName . '"');
        header('Content-Length: ' . (string) filesize($filePath));
        header('Cache-Control: private, max-age=0, must-revalidate');
        readfile($filePath);
    }
}
