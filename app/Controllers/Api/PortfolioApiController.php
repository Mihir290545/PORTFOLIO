<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ExperienceRepository;
use App\Repositories\ProfileRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\SkillRepository;
use App\Repositories\SocialLinkRepository;

final class PortfolioApiController extends BaseController
{
    public function index(Request $request): void
    {
        $profile = (new ProfileRepository())->get();
        unset($profile['id']);

        Response::json([
            'ok' => true,
            'data' => [
                'profile' => $profile,
                'socials' => (new SocialLinkRepository())->all(true),
                'skills' => (new SkillRepository())->categoriesWithSkills(true),
                'projects' => (new ProjectRepository())->all(true),
                'experiences' => (new ExperienceRepository())->all(true),
            ],
        ]);
    }

    public function projects(Request $request): void
    {
        Response::json([
            'ok' => true,
            'data' => (new ProjectRepository())->all(true),
        ]);
    }

    public function project(Request $request, string $slug): void
    {
        $project = (new ProjectRepository())->findBySlug($slug, true);
        if (!$project) {
            Response::json(['ok' => false, 'error' => 'Project not found'], 404);
            return;
        }
        Response::json(['ok' => true, 'data' => $project]);
    }

    public function skills(Request $request): void
    {
        Response::json([
            'ok' => true,
            'data' => (new SkillRepository())->categoriesWithSkills(true),
        ]);
    }
}
