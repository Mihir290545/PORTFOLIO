<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\ProfileRepository;
use App\Repositories\ResumeRepository;
use App\Repositories\SocialLinkRepository;

abstract class BaseController
{
    protected array $appConfig;

    public function __construct()
    {
        $this->appConfig = require BASE_PATH . '/config/app.php';
    }

    protected function sharedData(Request $request, string $pageTitle, ?string $metaDescription = null): array
    {
        $profile = (new ProfileRepository())->get();
        $socials = (new SocialLinkRepository())->all(true);
        $activeResume = (new ResumeRepository())->active();

        $canonicalBase = trim((string) ($profile['canonical_base_url'] ?? ''));
        if ($canonicalBase === '') {
            $canonicalBase = (string) ($this->appConfig['url'] ?? '');
        }
        $canonicalUrl = $canonicalBase !== '' ? rtrim($canonicalBase, '/') . $request->path() : '';

        return [
            'profile' => $profile,
            'socials' => $socials,
            'activeResume' => $activeResume,
            'pageTitle' => $pageTitle,
            'metaDescription' => $metaDescription ?: (string) ($profile['meta_description'] ?? ''),
            'currentPath' => $request->path(),
            'canonicalUrl' => $canonicalUrl,
            'appName' => (string) ($profile['site_name'] ?? 'MIHIR PORTFOLIO'),
        ];
    }

    protected function render(Request $request, string $template, array $data = [], string $pageTitle = 'MIHIR PORTFOLIO', ?string $metaDescription = null, int $status = 200): void
    {
        $shared = $this->sharedData($request, $pageTitle, $metaDescription);
        $html = View::render($template, array_merge($shared, $data), 'layouts/main');
        Response::html($html, $status);
    }
}
