<?php

declare(strict_types=1);

$base = 'http://127.0.0.1:8088';
$passed = 0;
$failed = 0;

function httpGet(string $url): array
{
    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 5,
        ],
    ]);
    $body = @file_get_contents($url, false, $ctx);
    $headers = $http_response_header ?? [];
    $status = 0;
    if (!empty($headers[0]) && preg_match('#HTTP/\S+\s+(\d{3})#', $headers[0], $m)) {
        $status = (int) $m[1];
    }
    return ['status' => $status, 'body' => (string) $body, 'headers' => $headers];
}

function check(bool $cond, string $label): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}\n";
    }
}

$publicRoutes = ['/', '/about', '/skills', '/projects', '/projects/tasksphere', '/projects/devdock', '/projects/financeflow', '/experience', '/resume', '/contact', '/sitemap.xml'];
foreach ($publicRoutes as $route) {
    $res = httpGet($base . $route);
    check($res['status'] === 200, "GET {$route} returns 200");
    check(!str_contains($res['body'], 'Fatal error') && !str_contains($res['body'], 'Warning:'), "GET {$route} has no PHP warnings/errors");
}

// Content restriction checks on Home
$home = httpGet($base . '/');
check(str_contains($home['body'], 'TaskSphere') && str_contains($home['body'], 'DevDock') && str_contains($home['body'], 'FinanceFlow'), 'Home renders all 3 projects');
check(!str_contains($home['body'], 'CGPA') && !str_contains($home['body'], 'Government Engineering College'), 'Home contains no academic/college info');

// 404 check
$notFound = httpGet($base . '/this-route-does-not-exist');
check($notFound['status'] === 404, 'Unknown route returns 404');

// Protected admin check
$admin = httpGet($base . '/admin');
check($admin['status'] === 302, 'Unauthenticated GET /admin redirects (302)');

// Secret file check
$env = httpGet($base . '/.env');
check($env['status'] !== 200, 'GET /.env is not accessible (status ' . $env['status'] . ')');

// JSON API checks
$apiPortfolio = httpGet($base . '/api/portfolio');
$json = json_decode($apiPortfolio['body'], true);
check($apiPortfolio['status'] === 200 && !empty($json['ok']) && count($json['data']['projects'] ?? []) === 3, 'GET /api/portfolio returns valid JSON with 3 projects');

echo "\nHTTP Smoke Tests Passed: {$passed}, Failed: {$failed}\n";
exit($failed > 0 ? 1 : 0);
