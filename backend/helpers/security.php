<?php
declare(strict_types=1);

function applyApiSecurityHeaders(): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

function jsonResponse(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE || headers_sent()) {
        return;
    }

    $currentSavePath = session_save_path();
    if ($currentSavePath === '' || !is_dir($currentSavePath) || !is_writable($currentSavePath)) {
        $localSessionDir = dirname(__DIR__) . '/storage/sessions';
        if (!is_dir($localSessionDir)) {
            @mkdir($localSessionDir, 0750, true);
        }
        if (is_dir($localSessionDir) && is_writable($localSessionDir)) {
            session_save_path($localSessionDir);
        } else {
            session_save_path(sys_get_temp_dir());
        }
    }

    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function generateCsrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function rotateCsrfToken(): void
{
    startSecureSession();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verifyCsrfToken(?string $submittedToken): bool
{
    startSecureSession();
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!is_string($sessionToken) || $sessionToken === '' || !is_string($submittedToken) || $submittedToken === '') {
        return false;
    }
    return hash_equals($sessionToken, $submittedToken);
}

function isAllowedOrigin(): bool
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') {
        return true;
    }

    $allowedRaw = (string) env(
        'ALLOWED_ORIGINS',
        'http://localhost:5173,http://127.0.0.1:5173,http://localhost:4173,http://127.0.0.1:4173'
    );
    $allowed = array_filter(array_map('trim', explode(',', $allowedRaw)));

    $host = $_SERVER['HTTP_HOST'] ?? '';
    if ($host !== '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $allowed[] = $scheme . '://' . $host;
    }

    return in_array($origin, $allowed, true);
}

function getClientIp(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function hashClientIp(string $ip): string
{
    $salt = (string) env('IP_HASH_SECRET', env('APP_URL', 'mihir-portfolio'));
    return hash_hmac('sha256', $ip, $salt);
}

function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function cleanSingleLineText(mixed $value): string
{
    $text = is_string($value) ? $value : '';
    $text = str_replace(["\0", "\r", "\n"], ' ', $text);
    return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
}

function cleanMultiLineText(mixed $value): string
{
    $text = is_string($value) ? $value : '';
    $text = str_replace("\0", '', $text);
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    return trim($text);
}

/**
 * Validates contact form input and returns [sanitizedData, errors].
 */
function validateContactPayload(array $input): array
{
    $errors = [];

    $honeypot = trim((string) ($input['website'] ?? ''));
    if ($honeypot !== '') {
        $errors['_spam'] = 'Invalid form submission.';
        return [[], $errors];
    }

    $name = cleanSingleLineText($input['name'] ?? '');
    $email = cleanSingleLineText($input['email'] ?? '');
    $subject = cleanSingleLineText($input['subject'] ?? '');
    $message = cleanMultiLineText($input['message'] ?? '');

    $nameLen = textLength($name);
    if ($nameLen < 2) {
        $errors['name'] = 'Please enter your name (at least 2 characters).';
    } elseif ($nameLen > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (textLength($email) > 160) {
        $errors['email'] = 'Email address must be 160 characters or fewer.';
    }

    $subjectLen = textLength($subject);
    if ($subjectLen < 3) {
        $errors['subject'] = 'Please enter a subject (at least 3 characters).';
    } elseif ($subjectLen > 150) {
        $errors['subject'] = 'Subject must be 150 characters or fewer.';
    }

    $messageLen = textLength($message);
    if ($messageLen < 10) {
        $errors['message'] = 'Please write a message (at least 10 characters).';
    } elseif ($messageLen > 3000) {
        $errors['message'] = 'Message must be 3000 characters or fewer.';
    }

    $sanitized = [
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
    ];

    return [$sanitized, $errors];
}
