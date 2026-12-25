<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

/**
 * Ensures the visitor is authenticated as an administrator.
 */
final class AuthMiddleware
{
    public function handle(Request $request): bool
    {
        $auth = new AuthService();
        if (!$auth->check()) {
            if ($request->expectsJson()) {
                Response::json(['ok' => false, 'error' => 'Unauthorized'], 401);
                return false;
            }
            Response::redirect('/admin/login');
            return false;
        }
        return true;
    }
}
