<?php

declare(strict_types=1);

use App\Controllers\Api\PortfolioApiController;
use App\Controllers\ContactController;
use App\Core\Router;
use App\Middleware\CsrfMiddleware;

return static function (Router $router): void {
    $router->get('/api/portfolio', [PortfolioApiController::class, 'index']);
    $router->get('/api/projects', [PortfolioApiController::class, 'projects']);
    $router->get('/api/projects/{slug}', [PortfolioApiController::class, 'project']);
    $router->get('/api/skills', [PortfolioApiController::class, 'skills']);
    $router->post('/api/contact', [ContactController::class, 'submit'], [CsrfMiddleware::class]);
};
