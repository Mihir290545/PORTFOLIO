<?php
declare(strict_types=1);

/**
 * Checks and increments rate limit state for a hashed client IP inside a transaction.
 * Returns [allowed => bool, retryAfter => int].
 */
function checkRateLimit(PDO $pdo, string $ipHash, int $maxRequests, int $windowSeconds): array
{
    $now = time();
    $startedTx = false;

    if (!$pdo->inTransaction()) {
        $pdo->beginTransaction();
        $startedTx = true;
    }

    try {
        $selectStmt = $pdo->prepare(
            'SELECT request_count, window_started_at FROM contact_rate_limits WHERE ip_hash = :ip_hash LIMIT 1'
        );
        $selectStmt->execute([':ip_hash' => $ipHash]);
        $row = $selectStmt->fetch();

        if (!$row) {
            $insertStmt = $pdo->prepare(
                'INSERT INTO contact_rate_limits (ip_hash, request_count, window_started_at)
                 VALUES (:ip_hash, 1, :window_started_at)'
            );
            $insertStmt->execute([
                ':ip_hash' => $ipHash,
                ':window_started_at' => $now,
            ]);
            if ($startedTx) {
                $pdo->commit();
            }
            return ['allowed' => true, 'retryAfter' => 0];
        }

        $windowStart = (int) $row['window_started_at'];
        $count = (int) $row['request_count'];
        $elapsed = $now - $windowStart;

        if ($elapsed >= $windowSeconds) {
            $resetStmt = $pdo->prepare(
                'UPDATE contact_rate_limits
                 SET request_count = 1, window_started_at = :window_started_at
                 WHERE ip_hash = :ip_hash'
            );
            $resetStmt->execute([
                ':window_started_at' => $now,
                ':ip_hash' => $ipHash,
            ]);
            if ($startedTx) {
                $pdo->commit();
            }
            return ['allowed' => true, 'retryAfter' => 0];
        }

        if ($count >= $maxRequests) {
            if ($startedTx) {
                $pdo->commit();
            }
            return ['allowed' => false, 'retryAfter' => max(1, $windowSeconds - $elapsed)];
        }

        $incrementStmt = $pdo->prepare(
            'UPDATE contact_rate_limits
             SET request_count = request_count + 1
             WHERE ip_hash = :ip_hash'
        );
        $incrementStmt->execute([':ip_hash' => $ipHash]);

        if ($startedTx) {
            $pdo->commit();
        }
        return ['allowed' => true, 'retryAfter' => 0];
    } catch (Throwable $e) {
        if ($startedTx && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
