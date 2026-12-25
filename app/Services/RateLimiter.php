<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use PDO;

/**
 * Database-backed rate limiter for shared hosting compatibility.
 */
final class RateLimiter
{
    public function tooManyAttempts(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT attempts, window_start, blocked_until FROM rate_limits WHERE rate_key = :key LIMIT 1');
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return false;
        }

        $now = time();
        if (!empty($row['blocked_until']) && strtotime((string) $row['blocked_until']) > $now) {
            return true;
        }

        $windowStart = strtotime((string) $row['window_start']);
        if (($now - $windowStart) > $decaySeconds) {
            $this->clear($key);
            return false;
        }

        return (int) $row['attempts'] >= $maxAttempts;
    }

    public function hit(string $key, int $maxAttempts, int $decaySeconds, int $blockSeconds = 900): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT id, attempts, window_start FROM rate_limits WHERE rate_key = :key LIMIT 1');
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $nowStr = date('Y-m-d H:i:s');
        $now = time();

        if (!$row || ($now - strtotime((string) $row['window_start'])) > $decaySeconds) {
            $upsert = $pdo->prepare(
                'INSERT INTO rate_limits (rate_key, attempts, window_start, blocked_until)
                 VALUES (:key, 1, :ws, NULL)
                 ON DUPLICATE KEY UPDATE attempts = 1, window_start = VALUES(window_start), blocked_until = NULL'
            );
            $upsert->execute([':key' => $key, ':ws' => $nowStr]);
            return 1;
        }

        $attempts = (int) $row['attempts'] + 1;
        $blockedUntil = $attempts >= $maxAttempts ? date('Y-m-d H:i:s', $now + $blockSeconds) : null;

        $update = $pdo->prepare('UPDATE rate_limits SET attempts = :attempts, blocked_until = :blocked WHERE id = :id');
        $update->execute([
            ':attempts' => $attempts,
            ':blocked' => $blockedUntil,
            ':id' => (int) $row['id'],
        ]);

        return $attempts;
    }

    public function clear(string $key): void
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM rate_limits WHERE rate_key = :key');
        $stmt->execute([':key' => $key]);
    }
}
