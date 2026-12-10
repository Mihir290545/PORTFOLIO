<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';
require_once __DIR__ . '/../helpers/rate_limiter.php';

loadEnv(dirname(__DIR__, 2) . '/.env');
applyApiSecurityHeaders();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
    header('Allow: POST');
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed. Use POST to submit the contact form.',
    ]);
}

if (!isAllowedOrigin()) {
    jsonResponse(403, [
        'success' => false,
        'message' => 'Request origin is not permitted.',
    ]);
}

$csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!verifyCsrfToken(is_string($csrfHeader) ? $csrfHeader : null)) {
    jsonResponse(403, [
        'success' => false,
        'message' => 'Invalid or expired security token. Please refresh and try again.',
    ]);
}

$rawBody = file_get_contents('php://input');
if ($rawBody === false || trim($rawBody) === '') {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Empty request payload.',
    ]);
}

if (strlen($rawBody) > 32768) {
    jsonResponse(413, [
        'success' => false,
        'message' => 'Request payload exceeds maximum allowed size.',
    ]);
}

$decoded = json_decode($rawBody, true);
if (!is_array($decoded)) {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Invalid JSON request body.',
    ]);
}

[$sanitized, $errors] = validateContactPayload($decoded);

if (isset($errors['_spam'])) {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Invalid submission detected.',
    ]);
}

if (!empty($errors)) {
    jsonResponse(422, [
        'success' => false,
        'message' => 'Please review the highlighted form fields.',
        'errors' => $errors,
    ]);
}

try {
    $pdo = getDatabaseConnection();

    $ipHash = hashClientIp(getClientIp());
    $maxRequests = max(1, (int) env('RATE_LIMIT_MAX_REQUESTS', '5'));
    $windowSeconds = max(60, (int) env('RATE_LIMIT_WINDOW_SECONDS', '900'));

    $rateState = checkRateLimit($pdo, $ipHash, $maxRequests, $windowSeconds);
    if (!$rateState['allowed']) {
        header('Retry-After: ' . $rateState['retryAfter']);
        jsonResponse(429, [
            'success' => false,
            'message' => 'Too many messages sent recently. Please wait a few minutes or email directly.',
        ]);
    }

    $userAgent = cleanSingleLineText(substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255));

    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message, ip_hash, user_agent)
         VALUES (:name, :email, :subject, :message, :ip_hash, :user_agent)'
    );

    $stmt->execute([
        ':name' => $sanitized['name'],
        ':email' => $sanitized['email'],
        ':subject' => $sanitized['subject'],
        ':message' => $sanitized['message'],
        ':ip_hash' => $ipHash,
        ':user_agent' => $userAgent !== '' ? $userAgent : null,
    ]);

    $insertedId = (int) $pdo->lastInsertId();
    rotateCsrfToken();

    jsonResponse(201, [
        'success' => true,
        'message' => 'Thank you for reaching out. Your message has been saved successfully.',
        'id' => $insertedId,
    ]);
} catch (Throwable $e) {
    error_log('Contact submission failure: ' . $e->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'Unable to process your message right now. Please try again later or email directly.',
    ]);
}
