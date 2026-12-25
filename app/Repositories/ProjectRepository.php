<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ProjectRepository
{
    public function all(bool $onlyPublished = true): array
    {
        $pdo = Database::getInstance();
        $sql = 'SELECT * FROM projects' . ($onlyPublished ? ' WHERE is_published = 1' : '') . ' ORDER BY display_order ASC, id ASC';
        $projects = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $this->attachImages($projects);
    }

    public function featured(int $limit = 3): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE is_published = 1 AND is_featured = 1 ORDER BY display_order ASC, id ASC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->attachImages($projects);
    }

    public function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        $pdo = Database::getInstance();
        $sql = 'SELECT * FROM projects WHERE slug = :slug' . ($onlyPublished ? ' AND is_published = 1' : '') . ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$project) {
            return null;
        }
        $list = $this->attachImages([$project]);
        return $list[0];
    }

    public function find(int $id): ?array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$project) {
            return null;
        }
        $list = $this->attachImages([$project]);
        return $list[0];
    }

    public function create(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO projects (
                title, slug, category, tech_stack, summary, description,
                features_json, challenges, implementation_details,
                live_url, github_url, is_featured, is_published, display_order
            ) VALUES (
                :title, :slug, :category, :tech_stack, :summary, :description,
                :features_json, :challenges, :implementation_details,
                :live_url, :github_url, :is_featured, :is_published, :display_order
            )'
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':category' => $data['category'],
            ':tech_stack' => $data['tech_stack'],
            ':summary' => $data['summary'],
            ':description' => $data['description'],
            ':features_json' => json_encode($data['features'] ?? [], JSON_UNESCAPED_UNICODE),
            ':challenges' => $data['challenges'] ?? null,
            ':implementation_details' => $data['implementation_details'] ?? null,
            ':live_url' => $data['live_url'] ?? null,
            ':github_url' => $data['github_url'] ?? null,
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_published' => !empty($data['is_published']) ? 1 : 0,
            ':display_order' => (int) ($data['display_order'] ?? 0),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE projects SET
                title = :title,
                slug = :slug,
                category = :category,
                tech_stack = :tech_stack,
                summary = :summary,
                description = :description,
                features_json = :features_json,
                challenges = :challenges,
                implementation_details = :implementation_details,
                live_url = :live_url,
                github_url = :github_url,
                is_featured = :is_featured,
                is_published = :is_published,
                display_order = :display_order
             WHERE id = :id'
        );
        return $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $data['slug'],
            ':category' => $data['category'],
            ':tech_stack' => $data['tech_stack'],
            ':summary' => $data['summary'],
            ':description' => $data['description'],
            ':features_json' => json_encode($data['features'] ?? [], JSON_UNESCAPED_UNICODE),
            ':challenges' => $data['challenges'] ?? null,
            ':implementation_details' => $data['implementation_details'] ?? null,
            ':live_url' => $data['live_url'] ?? null,
            ':github_url' => $data['github_url'] ?? null,
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_published' => !empty($data['is_published']) ? 1 : 0,
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function addImage(int $projectId, string $path, string $alt, bool $isPrimary = false): int
    {
        $pdo = Database::getInstance();
        if ($isPrimary) {
            $reset = $pdo->prepare('UPDATE project_images SET is_primary = 0 WHERE project_id = :pid');
            $reset->execute([':pid' => $projectId]);
        }
        $stmt = $pdo->prepare(
            'INSERT INTO project_images (project_id, image_path, alt_text, is_primary) VALUES (:pid, :path, :alt, :primary)'
        );
        $stmt->execute([
            ':pid' => $projectId,
            ':path' => $path,
            ':alt' => $alt,
            ':primary' => $isPrimary ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function deleteImage(int $imageId): ?string
    {
        $pdo = Database::getInstance();
        $find = $pdo->prepare('SELECT image_path FROM project_images WHERE id = :id LIMIT 1');
        $find->execute([':id' => $imageId]);
        $row = $find->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $del = $pdo->prepare('DELETE FROM project_images WHERE id = :id');
        $del->execute([':id' => $imageId]);
        return (string) $row['image_path'];
    }

    public function setPrimaryImage(int $projectId, int $imageId): void
    {
        $pdo = Database::getInstance();
        $reset = $pdo->prepare('UPDATE project_images SET is_primary = 0 WHERE project_id = :pid');
        $reset->execute([':pid' => $projectId]);
        $set = $pdo->prepare('UPDATE project_images SET is_primary = 1 WHERE id = :id AND project_id = :pid');
        $set->execute([':id' => $imageId, ':pid' => $projectId]);
    }

    public function updateImageOrder(int $projectId, int $imageId, int $order): void
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE project_images SET display_order = :ord WHERE id = :id AND project_id = :pid');
        $stmt->execute([':ord' => $order, ':id' => $imageId, ':pid' => $projectId]);
    }

    public function countAll(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    }

    private function attachImages(array $projects): array
    {
        if (empty($projects)) {
            return [];
        }

        $pdo = Database::getInstance();
        $ids = array_map(static fn (array $p): int => (int) $p['id'], $projects);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM project_images WHERE project_id IN ($placeholders) ORDER BY is_primary DESC, display_order ASC, id ASC");
        $stmt->execute($ids);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $byProject = [];
        foreach ($images as $img) {
            $byProject[(int) $img['project_id']][] = $img;
        }

        foreach ($projects as &$project) {
            $decodedFeatures = json_decode((string) ($project['features_json'] ?? '[]'), true);
            $project['features'] = is_array($decodedFeatures) ? $decodedFeatures : [];
            $project['tech_list'] = array_values(array_filter(array_map('trim', explode(',', (string) $project['tech_stack']))));
            $project['images'] = $byProject[(int) $project['id']] ?? [];
        }

        return $projects;
    }
}
