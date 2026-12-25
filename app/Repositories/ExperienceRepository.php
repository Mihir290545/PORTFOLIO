<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ExperienceRepository
{
    public function all(bool $onlyPublished = true): array
    {
        $pdo = Database::getInstance();
        $sql = 'SELECT * FROM experiences' . ($onlyPublished ? ' WHERE is_published = 1' : '') . ' ORDER BY display_order ASC, id ASC';
        $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $decoded = json_decode((string) ($row['responsibilities_json'] ?? '[]'), true);
            $row['responsibilities'] = is_array($decoded) ? $decoded : [];
        }

        return $rows;
    }

    public function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM experiences WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $decoded = json_decode((string) ($row['responsibilities_json'] ?? '[]'), true);
        $row['responsibilities'] = is_array($decoded) ? $decoded : [];
        return $row;
    }

    public function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO experiences (position, company, location, employment_type, summary, responsibilities_json, display_order, is_published)
             VALUES (:position, :company, :location, :employment_type, :summary, :responsibilities_json, :display_order, :is_published)'
        );
        $stmt->execute([
            ':position' => $data['position'],
            ':company' => $data['company'],
            ':location' => $data['location'] ?? null,
            ':employment_type' => $data['employment_type'] ?? 'Internship',
            ':summary' => $data['summary'] ?? null,
            ':responsibilities_json' => json_encode($data['responsibilities'] ?? [], JSON_UNESCAPED_UNICODE),
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_published' => !empty($data['is_published']) ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE experiences SET
                position = :position,
                company = :company,
                location = :location,
                employment_type = :employment_type,
                summary = :summary,
                responsibilities_json = :responsibilities_json,
                display_order = :display_order,
                is_published = :is_published
             WHERE id = :id'
        );
        return $stmt->execute([
            ':position' => $data['position'],
            ':company' => $data['company'],
            ':location' => $data['location'] ?? null,
            ':employment_type' => $data['employment_type'] ?? 'Internship',
            ':summary' => $data['summary'] ?? null,
            ':responsibilities_json' => json_encode($data['responsibilities'] ?? [], JSON_UNESCAPED_UNICODE),
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_published' => !empty($data['is_published']) ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM experiences WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
