<?php
declare(strict_types=1);

/**
 * Router script for PHP's built-in development server:
 *   php -S 127.0.0.1:8000 backend/router.php
 */
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$routes = [
    '/api/csrf-token.php' => __DIR__ . '/api/csrf-token.php',
    '/api/contact.php' => __DIR__ . '/api/contact.php',
    '/api/health.php' => __DIR__ . '/api/health.php',
];

if (isset($routes[$uriPath]) && is_file($routes[$uriPath])) {
    require $routes[$uriPath];
    return true;
}

http_response_code(404);
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => false,
    'message' => 'API endpoint not found.',
]);
return true;
