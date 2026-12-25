<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\CsrfService;

/**
 * Validates CSRF token on POST/PUT/PATCH/DELETE requests.
 */
final class CsrfMiddleware
{
    public function handle(Request $request): bool
    {
        $token = $request->input('_csrf') ?? $request->header('X-CSRF-Token');
        $form = (string) ($request->input('_csrf_form', 'default'));

        if (!CsrfService::verify(is_string($token) ? $token : null, $form)) {
            if ($request->expectsJson()) {
                Response::json(['ok' => false, 'error' => 'Invalid or expired security token. Please refresh and try again.'], 419);
                return false;
            }
            Session::flash('error', 'Your session token expired. Please try again.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            Response::redirect($referer);
            return false;
        }

        return true;
    }
}
