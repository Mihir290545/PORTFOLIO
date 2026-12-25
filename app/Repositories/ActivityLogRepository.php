<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ActivityLogRepository
{
    public function recent(int $limit = 12): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT l.*, a.name AS admin_name
             FROM admin_activity_logs l
             LEFT JOIN admins a ON a.id = l.admin_id
             ORDER BY l.created_at DESC, l.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
