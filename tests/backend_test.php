<?php
declare(strict_types=1);

ob_start();
require_once __DIR__ . '/../backend/config/env.php';
require_once __DIR__ . '/../backend/config/database.php';
require_once __DIR__ . '/../backend/helpers/security.php';
require_once __DIR__ . '/../backend/helpers/rate_limiter.php';

$failures = 0;

function assertTrue(bool $condition, string $label): void
{
    global $failures;
    if ($condition) {
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        echo "[FAIL] {$label}\n";
    }
}

// 1. Validation tests
[$clean, $errors] = validateContactPayload([
    'name' => "  Mihir   Test \r\n",
    'email' => 'recruiter@example.com',
    'subject' => 'Interview Invitation',
    'message' => "Hello Mihir,\r\nWe saw your PHP and React work.",
    'website' => '',
]);
assertTrue(empty($errors), 'Valid payload passes validation');
assertTrue($clean['name'] === 'Mihir Test', 'Single-line cleaner strips newlines and collapses spaces');
assertTrue(str_contains($clean['message'], "\n") && !str_contains($clean['message'], "\r"), 'Multi-line cleaner normalizes CRLF');

// 2. Invalid email & empty payload
[, $badErrors] = validateContactPayload([
    'name' => 'A',
    'email' => 'invalid@@email',
    'subject' => 'No',
    'message' => 'Too short',
    'website' => '',
]);
assertTrue(
    isset($badErrors['name'], $badErrors['email'], $badErrors['subject'], $badErrors['message']),
    'Invalid payload flags all invalid fields'
);

// 3. Honeypot spam rejection
[, $spamErrors] = validateContactPayload([
    'name' => 'Bot Name',
    'email' => 'bot@example.com',
    'subject' => 'Buy links',
    'message' => 'Spam message body long enough.',
    'website' => 'https://spam.example',
]);
assertTrue(isset($spamErrors['_spam']), 'Honeypot catches automated spam submission');

// 4. IP hashing never returns plaintext IP
$rawIp = '192.168.10.25';
$hashed = hashClientIp($rawIp);
assertTrue(strlen($hashed) === 64 && $hashed !== $rawIp, 'Client IP is hashed via SHA-256 HMAC');

// 5. CSRF token generation, verification, and rotation
$token1 = generateCsrfToken();
assertTrue(strlen($token1) === 64 && verifyCsrfToken($token1), 'Generated CSRF token validates cleanly');
assertTrue(!verifyCsrfToken('invalid-token'), 'Mismatched CSRF token fails verification');
rotateCsrfToken();
$token2 = generateCsrfToken();
assertTrue($token2 !== $token1 && verifyCsrfToken($token2) && !verifyCsrfToken($token1), 'CSRF rotation invalidates previous token');

// 6. Origin allowlist check
$_SERVER['HTTP_ORIGIN'] = 'http://localhost:5173';
assertTrue(isAllowedOrigin(), 'Configured localhost origin is allowed');
$_SERVER['HTTP_ORIGIN'] = 'https://evil-phishing.example';
assertTrue(!isAllowedOrigin(), 'Untrusted external origin is rejected');
unset($_SERVER['HTTP_ORIGIN']);

// 7. PDO prepared statement SQL injection resistance & transactional rate limiter
$pdo = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
initializeSqliteSchema($pdo);

$sqliName = "Robert'); DROP TABLE contact_messages; --";
$stmt = $pdo->prepare(
    'INSERT INTO contact_messages (name, email, subject, message, ip_hash, user_agent)
     VALUES (:name, :email, :subject, :message, :ip_hash, :user_agent)'
);
$stmt->execute([
    ':name' => $sqliName,
    ':email' => 'sqli@example.com',
    ':subject' => 'Security test',
    ':message' => 'Testing PDO prepared statements against SQL injection.',
    ':ip_hash' => $hashed,
    ':user_agent' => 'PHP-CLI-QA',
]);

$rows = $pdo->query('SELECT name FROM contact_messages')->fetchAll();
assertTrue(count($rows) === 1 && $rows[0]['name'] === $sqliName, 'Prepared statement stores SQL injection string safely');

// 8. Rate limiter enforcement
$rateAllowed = [];
for ($i = 1; $i <= 3; $i++) {
    $res = checkRateLimit($pdo, $hashed, 2, 900);
    $rateAllowed[] = $res['allowed'];
}
assertTrue($rateAllowed === [true, true, false], 'Rate limiter allows max requests and blocks subsequent requests');

if ($failures > 0) {
    echo "\n{$failures} test(s) failed.\n";
    exit(1);
}

echo "\nAll PHP backend QA tests passed.\n";
exit(0);
