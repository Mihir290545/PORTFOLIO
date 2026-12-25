<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\ExperienceRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\SkillRepository;

final class PageController extends BaseController
{
    public function home(Request $request): void
    {
        $projects = (new ProjectRepository())->featured(3);
        $skillCategories = (new SkillRepository())->categoriesWithSkills(true);
        $experiences = (new ExperienceRepository())->all(true);

        $this->render($request, 'pages/home', [
            'projects' => $projects,
            'skillCategories' => array_slice($skillCategories, 0, 4),
            'experiences' => $experiences,
        ], 'Mihir Raval — PHP Developer | Backend Developer | Full Stack Developer');
    }

    public function about(Request $request): void
    {
        $this->render($request, 'pages/about', [], 'About — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function skills(Request $request): void
    {
        $categories = (new SkillRepository())->categoriesWithSkills(true);

        $this->render($request, 'pages/skills', [
            'categories' => $categories,
        ], 'Skills — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function projects(Request $request): void
    {
        $projects = (new ProjectRepository())->all(true);

        $this->render($request, 'pages/projects', [
            'projects' => $projects,
        ], 'Projects — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function projectDetails(Request $request, string $slug): void
    {
        $project = (new ProjectRepository())->findBySlug($slug, true);
        if (!$project) {
            $this->notFound($request);
            return;
        }

        $this->render($request, 'pages/project-details', [
            'project' => $project,
        ], $project['title'] . ' — Project Details | MIHIR PORTFOLIO', $project['summary']);
    }

    public function experience(Request $request): void
    {
        $experiences = (new ExperienceRepository())->all(true);

        $this->render($request, 'pages/experience', [
            'experiences' => $experiences,
        ], 'Experience — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function contact(Request $request): void
    {
        $this->render($request, 'pages/contact', [], 'Contact — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function notFound(Request $request): void
    {
        $this->render($request, 'errors/404', [], '404 Page Not Found | MIHIR PORTFOLIO', null, 404);
    }

    public function sitemap(Request $request): void
    {
        $projects = (new ProjectRepository())->all(true);
        $scheme = $request->isHttps() ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = $scheme . '://' . $host;

        $urls = ['/', '/about', '/skills', '/projects', '/experience', '/resume', '/contact'];
        foreach ($projects as $project) {
            $urls[] = '/projects/' . $project['slug'];
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $path) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($base . $path, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        Response::xml($xml, 200);
    }
}
