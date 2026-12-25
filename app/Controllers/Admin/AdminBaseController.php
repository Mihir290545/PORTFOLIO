<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\MessageRepository;
use App\Services\AuthService;

abstract class AdminBaseController
{
    protected array $appConfig;
    protected AuthService $auth;

    public function __construct()
    {
        $this->appConfig = require BASE_PATH . '/config/app.php';
        $this->auth = new AuthService();
    }

    protected function renderAdmin(Request $request, string $template, array $data = [], string $pageTitle = 'Admin — MIHIR PORTFOLIO', ?string $layout = 'layouts/admin'): void
    {
        $unreadCount = 0;
        if ($this->auth->check()) {
            $unreadCount = (new MessageRepository())->countUnread();
        }

        $shared = [
            'pageTitle' => $pageTitle,
            'currentAdmin' => $this->auth->current(),
            'currentPath' => $request->path(),
            'unreadCount' => $unreadCount,
        ];

        $html = View::render($template, array_merge($shared, $data), $layout);
        Response::html($html, 200);
    }
}
