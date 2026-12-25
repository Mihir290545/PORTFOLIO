<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Helpers\Str;
use App\Repositories\SkillRepository;

final class SkillController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $categories = (new SkillRepository())->categoriesWithSkills(false);
        $this->renderAdmin($request, 'admin/skills', [
            'categories' => $categories,
        ], 'Skills — Admin | MIHIR PORTFOLIO');
    }

    public function storeCategory(Request $request): void
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            Session::flash('error', 'Category name is required.');
            Response::redirect('/admin/skills');
            return;
        }

        $repo = new SkillRepository();
        $id = $repo->createCategory([
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => trim((string) $request->input('description', '')),
            'display_order' => (int) $request->input('display_order', 0),
            'is_active' => true,
        ]);

        $this->auth->logActivity($this->auth->id(), 'skill_category_create', 'skill_categories', $id, 'Created skill category: ' . $name, $request->ip());
        Session::flash('success', 'Skill category added.');
        Response::redirect('/admin/skills');
    }

    public function storeSkill(Request $request): void
    {
        $categoryId = (int) $request->input('category_id', 0);
        $name = trim((string) $request->input('name', ''));

        if ($categoryId <= 0 || $name === '') {
            Session::flash('error', 'Category and skill name are required.');
            Response::redirect('/admin/skills');
            return;
        }

        $repo = new SkillRepository();
        $id = $repo->createSkill([
            'category_id' => $categoryId,
            'name' => $name,
            'display_order' => (int) $request->input('display_order', 0),
            'is_active' => true,
        ]);

        $this->auth->logActivity($this->auth->id(), 'skill_create', 'skills', $id, 'Added skill: ' . $name, $request->ip());
        Session::flash('success', 'Skill added.');
        Response::redirect('/admin/skills');
    }

    public function deleteSkill(Request $request, string $id): void
    {
        (new SkillRepository())->deleteSkill((int) $id);
        $this->auth->logActivity($this->auth->id(), 'skill_delete', 'skills', (int) $id, 'Deleted skill', $request->ip());
        Session::flash('success', 'Skill deleted.');
        Response::redirect('/admin/skills');
    }

    public function deleteCategory(Request $request, string $id): void
    {
        (new SkillRepository())->deleteCategory((int) $id);
        $this->auth->logActivity($this->auth->id(), 'skill_category_delete', 'skill_categories', (int) $id, 'Deleted skill category', $request->ip());
        Session::flash('success', 'Category deleted.');
        Response::redirect('/admin/skills');
    }
}
