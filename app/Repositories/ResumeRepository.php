<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ResumeRepository
{
    public function active(): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM resume_files WHERE is_active = 1 ORDER BY id DESC LIMIT 1');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function all(): array
    {
        $pdo = Database::getInstance();
        return $pdo->query('SELECT * FROM resume_files ORDER BY created_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setActiveUpload(array $data, int $adminId): int
    {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();
        try {
            $pdo->exec('UPDATE resume_files SET is_active = 0 WHERE is_active = 1');

            $stmt = $pdo->prepare(
                'INSERT INTO resume_files (original_filename, stored_filename, mime_type, file_size, is_active, uploaded_by)
                 VALUES (:orig, :stored, :mime, :size, 1, :admin_id)'
            );
            $stmt->execute([
                ':orig' => $data['original_filename'],
                ':stored' => $data['stored_filename'],
                ':mime' => $data['mime_type'],
                ':size' => (int) $data['file_size'],
                ':admin_id' => $adminId,
            ]);
            $id = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): ?string
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT stored_filename FROM resume_files WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $del = $pdo->prepare('DELETE FROM resume_files WHERE id = :id');
        $del->execute([':id' => $id]);
        return (string) $row['stored_filename'];
    }
}
