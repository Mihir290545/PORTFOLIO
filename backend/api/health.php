<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/security.php';

applyApiSecurityHeaders();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

try {
    $pdo = getDatabaseConnection();
    $pdo->query('SELECT 1');

    jsonResponse(200, [
        'success' => true,
        'status' => 'ok',
        'database' => 'connected',
    ]);
} catch (Throwable $e) {
    error_log('Portfolio health check failed: ' . $e->getMessage());
    jsonResponse(503, [
        'success' => false,
        'status' => 'degraded',
        'database' => 'unavailable',
    ]);
}
