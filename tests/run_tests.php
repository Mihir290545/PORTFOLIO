<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/app/Core/Autoloader.php';
\App\Core\Autoloader::register(BASE_PATH);
\App\Helpers\Env::load(BASE_PATH . '/.env');

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}\n";
    }
}

// 1. Database connection
$dbConfig = require BASE_PATH . '/config/database.php';
$pdo = \App\Core\Database::connect($dbConfig);
assertTrue($pdo instanceof PDO, 'Database PDO connection established');

// 2. Seeded data integrity
$projects = (new \App\Repositories\ProjectRepository())->all(true);
assertTrue(count($projects) === 3, 'Exactly 3 seeded projects published');
assertTrue($projects[0]['github_url'] === null, 'TaskSphere GitHub URL is unset until verified');

$categories = (new \App\Repositories\SkillRepository())->categoriesWithSkills(true);
assertTrue(count($categories) === 7, '7 skill categories seeded');

$experiences = (new \App\Repositories\ExperienceRepository())->all(true);
assertTrue(count($experiences) === 1 && $experiences[0]['company'] === 'Depple Sorf Pvt. Ltd.', 'Internship experience seeded');

// 3. No default admin account exists
$auth = new \App\Services\AuthService();
assertTrue(!$auth->hasAnyAdmin(), 'No default hardcoded admin account exists');

// 4. Validator tests
$badContact = \App\Validators\Validator::contact(['name' => 'A', 'email' => 'bad', 'subject' => 'Hi', 'message' => 'Short']);
assertTrue(!$badContact['valid'] && count($badContact['errors']) === 4, 'Contact validator rejects invalid input');

$goodContact = \App\Validators\Validator::contact([
    'name' => 'Test Visitor',
    'email' => 'Visitor@Example.COM',
    'subject' => 'Project Inquiry',
    'message' => 'Hello Mihir, I would like to discuss a PHP backend role.',
]);
assertTrue($goodContact['valid'] && $goodContact['data']['email'] === 'visitor@example.com', 'Contact validator normalizes valid email');

assertTrue(\App\Validators\Validator::strongPassword('weak') !== null, 'Strong password rejects weak password');
assertTrue(\App\Validators\Validator::strongPassword('StrongPass#2026') === null, 'Strong password accepts compliant password');

// 5. CSRF tests
$_SESSION = [];
$token = \App\Services\CsrfService::token('test_form');
assertTrue(\App\Services\CsrfService::verify($token, 'test_form'), 'CSRF accepts valid token');
assertTrue(!\App\Services\CsrfService::verify('invalid', 'test_form'), 'CSRF rejects invalid token');

// 6. RateLimiter tests
$limiter = new \App\Services\RateLimiter();
$testKey = 'test_rate_' . bin2hex(random_bytes(4));
$limiter->hit($testKey, 2, 60, 60);
assertTrue(!$limiter->tooManyAttempts($testKey, 2, 60), 'RateLimiter allows under threshold');
$limiter->hit($testKey, 2, 60, 60);
assertTrue($limiter->tooManyAttempts($testKey, 2, 60), 'RateLimiter blocks at threshold');
$limiter->clear($testKey);

// 7. MessageRepository CRUD test
$msgRepo = new \App\Repositories\MessageRepository();
$msgId = $msgRepo->create([
    'name' => 'QA Test',
    'email' => 'qa@example.com',
    'subject' => 'QA Subject',
    'message' => 'QA test message body for verification.',
    'ip_address' => '127.0.0.1',
    'user_agent' => 'PHP-CLI-Test',
]);
assertTrue($msgId > 0, 'MessageRepository creates contact message in MySQL');
assertTrue($msgRepo->updateStatus($msgId, 'read'), 'MessageRepository updates status to read');
assertTrue($msgRepo->delete($msgId), 'MessageRepository deletes test message');

echo "\nTotal Passed: {$passed}, Failed: {$failed}\n";
exit($failed > 0 ? 1 : 0);
