<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../helpers/security.php';

loadEnv(dirname(__DIR__, 2) . '/.env');
applyApiSecurityHeaders();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

if (!isAllowedOrigin()) {
    jsonResponse(403, [
        'success' => false,
        'message' => 'Origin not permitted.',
    ]);
}

$token = generateCsrfToken();

jsonResponse(200, [
    'success' => true,
    'csrfToken' => $token,
]);
