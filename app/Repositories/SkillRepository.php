<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class SkillRepository
{
    public function categoriesWithSkills(bool $onlyActive = true): array
    {
        $pdo = Database::getInstance();
        $catSql = 'SELECT * FROM skill_categories' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY display_order ASC, id ASC';
        $categories = $pdo->query($catSql)->fetchAll(PDO::FETCH_ASSOC);

        $skillSql = 'SELECT * FROM skills' . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY display_order ASC, id ASC';
        $skills = $pdo->query($skillSql)->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($skills as $skill) {
            $grouped[(int) $skill['category_id']][] = $skill;
        }

        foreach ($categories as &$category) {
            $category['skills'] = $grouped[(int) $category['id']] ?? [];
        }

        return $categories;
    }

    public function createCategory(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO skill_categories (name, slug, description, display_order, is_active)
             VALUES (:name, :slug, :description, :display_order, :is_active)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'],
            ':description' => $data['description'] ?? null,
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function createSkill(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO skills (category_id, name, display_order, is_active)
             VALUES (:category_id, :name, :display_order, :is_active)'
        );
        $stmt->execute([
            ':category_id' => (int) $data['category_id'],
            ':name' => $data['name'],
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function updateSkill(int $id, array $data): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE skills SET category_id = :category_id, name = :name, display_order = :display_order, is_active = :is_active WHERE id = :id'
        );
        return $stmt->execute([
            ':category_id' => (int) $data['category_id'],
            ':name' => $data['name'],
            ':display_order' => (int) ($data['display_order'] ?? 0),
            ':is_active' => !empty($data['is_active']) ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function deleteSkill(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM skills WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function deleteCategory(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM skill_categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int
    {
        $pdo = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM skills WHERE is_active = 1')->fetchColumn();
    }
}
