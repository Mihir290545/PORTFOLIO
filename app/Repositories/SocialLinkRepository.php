<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class SocialLinkRepository
{
    public function all(bool $onlyActive = true): array
    {
        $pdo = Database::getInstance();
        $sql = 'SELECT * FROM social_links';
        if ($onlyActive) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id ASC';
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM social_links WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO social_links (platform, label, url, icon_key, display_order, is_active)
             VALUES (:platform, :label, :url, :icon_key, :display_order, :is_active)'
        );
        $stmt->execute([
            ':platform' => $data['platform'],
            ':label' => $data['label'],
            ':url' => $data['url'],
            ':icon_key' => $data['icon_key'],
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE social_links SET platform = :platform, label = :label, url = :url, icon_key = :icon_key, display_order = :display_order, is_active = :is_active WHERE id = :id'
        );
        return $stmt->execute([
            ':platform' => $data['platform'],
            ':label' => $data['label'],
            ':url' => $data['url'],
            ':icon_key' => $data['icon_key'],
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM social_links WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
