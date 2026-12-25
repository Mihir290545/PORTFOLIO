<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class MessageRepository
{
    public function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (name, email, subject, message, status, ip_address, user_agent)
             VALUES (:name, :email, :subject, :message, "unread", :ip, :ua)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':subject' => $data['subject'],
            ':message' => $data['message'],
            ':ip' => $data['ip_address'] ?? null,
            ':ua' => $data['user_agent'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function all(?string $status = null): array
    {
        $pdo = Database::getInstance();
        if ($status !== null && in_array($status, ['unread', 'read', 'archived'], true)) {
            $stmt = $pdo->prepare('SELECT * FROM contact_messages WHERE status = :status ORDER BY created_at DESC');
            $stmt->execute([':status' => $status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM contact_messages WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['unread', 'read', 'archived'], true)) {
            return false;
        }
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE contact_messages SET status = :status, read_at = CASE WHEN :status_read = "read" AND read_at IS NULL THEN NOW() ELSE read_at END WHERE id = :id');
        return $stmt->execute([
            ':status' => $status,
            ':status_read' => $status,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function countUnread(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE status = "unread"')->fetchColumn();
    }

    public function countAll(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    }
}
