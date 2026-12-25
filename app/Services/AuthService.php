<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use PDO;

/**
 * Admin authentication, lockout protection, and first-admin setup service.
 */
final class AuthService
{
    private const SESSION_ADMIN_ID = 'admin_id';
    private const SESSION_ADMIN_NAME = 'admin_name';
    private const SESSION_ADMIN_EMAIL = 'admin_email';
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900; // 15 minutes

    public function hasAnyAdmin(): bool
    {
        $pdo = Database::getInstance();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        return $count > 0;
    }

    public function createInitialAdmin(string $name, string $email, string $password, string $ip): array
    {
        if ($this->hasAnyAdmin()) {
            return ['ok' => false, 'error' => 'Initial setup has already been completed.'];
        }

        $pdo = Database::getInstance();
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO admins (name, email, password_hash, is_active) VALUES (:name, :email, :hash, 1)'
        );
        $stmt->execute([
            ':name' => trim($name),
            ':email' => strtolower(trim($email)),
            ':hash' => $hash,
        ]);

        $adminId = (int) $pdo->lastInsertId();
        $this->logActivity($adminId, 'admin_initial_setup', 'admins', $adminId, 'Initial administrator created', $ip);

        return ['ok' => true, 'admin_id' => $adminId];
    }

    public function attemptLogin(string $email, string $password, string $ip): array
    {
        $email = strtolower(trim($email));
        $limiter = new RateLimiter();
        $rateKey = 'login:' . $ip;

        if ($limiter->tooManyAttempts($rateKey, self::MAX_ATTEMPTS, self::LOCKOUT_SECONDS)) {
            Logger::security('Login rate limit exceeded', ['ip' => $ip, 'email' => $email]);
            return ['ok' => false, 'error' => 'Too many login attempts. Please try again in 15 minutes.'];
        }

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin || !(bool) $admin['is_active']) {
            $limiter->hit($rateKey, self::MAX_ATTEMPTS, self::LOCKOUT_SECONDS, self::LOCKOUT_SECONDS);
            Logger::security('Failed login attempt (unknown/inactive user)', ['ip' => $ip, 'email' => $email]);
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        if (!empty($admin['locked_until']) && strtotime((string) $admin['locked_until']) > time()) {
            return ['ok' => false, 'error' => 'Account is temporarily locked due to failed attempts. Please try again later.'];
        }

        if (!password_verify($password, (string) $admin['password_hash'])) {
            $limiter->hit($rateKey, self::MAX_ATTEMPTS, self::LOCKOUT_SECONDS, self::LOCKOUT_SECONDS);
            $attempts = (int) $admin['failed_login_attempts'] + 1;
            $lockedUntil = $attempts >= self::MAX_ATTEMPTS ? date('Y-m-d H:i:s', time() + self::LOCKOUT_SECONDS) : null;

            $upd = $pdo->prepare('UPDATE admins SET failed_login_attempts = :attempts, locked_until = :locked WHERE id = :id');
            $upd->execute([
                ':attempts' => $attempts,
                ':locked' => $lockedUntil,
                ':id' => (int) $admin['id'],
            ]);

            Logger::security('Failed login attempt (bad password)', ['ip' => $ip, 'admin_id' => $admin['id']]);
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        if (password_needs_rehash((string) $admin['password_hash'], PASSWORD_DEFAULT)) {
            $rehash = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
            $rehash->execute([
                ':hash' => password_hash($password, PASSWORD_DEFAULT),
                ':id' => (int) $admin['id'],
            ]);
        }

        $limiter->clear($rateKey);
        $reset = $pdo->prepare(
            'UPDATE admins SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW(), last_login_ip = :ip WHERE id = :id'
        );
        $reset->execute([':ip' => $ip, ':id' => (int) $admin['id']]);

        Session::regenerate();
        Session::set(self::SESSION_ADMIN_ID, (int) $admin['id']);
        Session::set(self::SESSION_ADMIN_NAME, (string) $admin['name']);
        Session::set(self::SESSION_ADMIN_EMAIL, (string) $admin['email']);

        $this->logActivity((int) $admin['id'], 'admin_login', 'admins', (int) $admin['id'], 'Admin signed in', $ip);

        return ['ok' => true, 'admin' => $admin];
    }

    public function check(): bool
    {
        return (int) Session::get(self::SESSION_ADMIN_ID, 0) > 0;
    }

    public function id(): ?int
    {
        $id = (int) Session::get(self::SESSION_ADMIN_ID, 0);
        return $id > 0 ? $id : null;
    }

    public function current(): ?array
    {
        $id = $this->id();
        if ($id === null) {
            return null;
        }
        return [
            'id' => $id,
            'name' => (string) Session::get(self::SESSION_ADMIN_NAME, ''),
            'email' => (string) Session::get(self::SESSION_ADMIN_EMAIL, ''),
        ];
    }

    public function logout(string $ip): void
    {
        $id = $this->id();
        if ($id !== null) {
            $this->logActivity($id, 'admin_logout', 'admins', $id, 'Admin signed out', $ip);
        }
        Session::destroy();
    }

    public function changePassword(int $adminId, string $currentPassword, string $newPassword, string $ip): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $adminId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || !password_verify($currentPassword, (string) $row['password_hash'])) {
            return ['ok' => false, 'error' => 'Current password is incorrect.'];
        }

        $upd = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $upd->execute([
            ':hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id' => $adminId,
        ]);

        Session::regenerate();
        $this->logActivity($adminId, 'admin_password_change', 'admins', $adminId, 'Password updated', $ip);

        return ['ok' => true];
    }

    public function logActivity(?int $adminId, string $action, ?string $entityType, ?int $entityId, string $details, string $ip): void
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO admin_activity_logs (admin_id, action, entity_type, entity_id, details, ip_address)
             VALUES (:admin_id, :action, :entity_type, :entity_id, :details, :ip)'
        );
        $stmt->execute([
            ':admin_id' => $adminId,
            ':action' => $action,
            ':entity_type' => $entityType,
            ':entity_id' => $entityId,
            ':details' => $details,
            ':ip' => $ip,
        ]);
    }
}
