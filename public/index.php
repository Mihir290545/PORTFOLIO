<?php

declare(strict_types=1);

use App\Controllers\PageController;
use App\Core\Autoloader;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Helpers\Env;
use App\Services\Logger;

// Support both standard structure (public/ inside root) and shared hosting (htdocs/)
$basePath = is_dir(dirname(__DIR__) . '/app')
    ? dirname(__DIR__)
    : __DIR__;

define('BASE_PATH', $basePath);

require_once BASE_PATH . '/app/Core/Autoloader.php';
Autoloader::register(BASE_PATH);

Env::load(BASE_PATH . '/.env');

$appConfig = require BASE_PATH . '/config/app.php';
date_default_timezone_set((string) ($appConfig['timezone'] ?? 'Asia/Kolkata'));

ini_set('display_errors', !empty($appConfig['debug']) ? '1' : '0');
error_reporting(E_ALL);

Logger::init(BASE_PATH . '/storage/logs');
View::setBasePath(BASE_PATH . '/resources/views');

$request = new Request();

try {
    $dbConfig = require BASE_PATH . '/config/database.php';
    Database::connect($dbConfig);
    Session::start($appConfig['session'] ?? [], $request->isHttps());

    $router = new Router();
    $registerWeb = require BASE_PATH . '/routes/web.php';
    $registerApi = require BASE_PATH . '/routes/api.php';
    $registerWeb($router);
    $registerApi($router);

    if (!$router->dispatch($request)) {
        if ($request->expectsJson()) {
            Response::json(['ok' => false, 'error' => 'Endpoint not found'], 404);
        } else {
            (new PageController())->notFound($request);
        }
    }
} catch (\Throwable $e) {
    Logger::error('Unhandled application exception', [
        'message' => $e->getMessage(),
        'path' => $request->path(),
    ]);

    if ($request->expectsJson()) {
        Response::json(['ok' => false, 'error' => 'An internal server error occurred.'], 500);
    } else {
        Response::html(
            '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Service Unavailable</title></head><body style="font-family:system-ui,sans-serif;max-width:600px;margin:4rem auto;padding:1.5rem;"><h1>Service Temporarily Unavailable</h1><p>Please check the database configuration or try again shortly.</p></body></html>',
            500
        );
    }
}
