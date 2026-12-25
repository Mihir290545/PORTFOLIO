<?php

declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ExperienceController;
use App\Controllers\Admin\MessageController;
use App\Controllers\Admin\ProjectController;
use App\Controllers\Admin\ResumeAdminController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\SkillController;
use App\Controllers\ContactController;
use App\Controllers\PageController;
use App\Controllers\ResumeController;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

return static function (Router $router): void {
    // Public pages
    $router->get('/', [PageController::class, 'home']);
    $router->get('/about', [PageController::class, 'about']);
    $router->get('/skills', [PageController::class, 'skills']);
    $router->get('/projects', [PageController::class, 'projects']);
    $router->get('/projects/{slug}', [PageController::class, 'projectDetails']);
    $router->get('/experience', [PageController::class, 'experience']);
    $router->get('/resume', [ResumeController::class, 'index']);
    $router->get('/resume/view', [ResumeController::class, 'view']);
    $router->get('/resume/download', [ResumeController::class, 'download']);
    $router->get('/contact', [PageController::class, 'contact']);
    $router->post('/contact', [ContactController::class, 'submit'], [CsrfMiddleware::class]);
    $router->get('/sitemap.xml', [PageController::class, 'sitemap']);

    // Admin authentication & first-run setup
    $router->get('/admin/setup', [AuthController::class, 'showSetup']);
    $router->post('/admin/setup', [AuthController::class, 'setup'], [CsrfMiddleware::class]);
    $router->get('/admin/login', [AuthController::class, 'showLogin']);
    $router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
    $router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Private Admin Dashboard
    $router->get('/admin', [DashboardController::class, 'index'], [AuthMiddleware::class]);

    // Admin Projects
    $router->get('/admin/projects', [ProjectController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/projects', [ProjectController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->get('/admin/projects/{id}/edit', [ProjectController::class, 'edit'], [AuthMiddleware::class]);
    $router->post('/admin/projects/{id}/update', [ProjectController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/projects/{id}/delete', [ProjectController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/projects/{id}/images', [ProjectController::class, 'uploadImage'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/projects/{id}/images/{imageId}/primary', [ProjectController::class, 'setPrimaryImage'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/projects/{id}/images/{imageId}/order', [ProjectController::class, 'updateImageOrder'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/projects/{id}/images/{imageId}/delete', [ProjectController::class, 'deleteImage'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Admin Skills
    $router->get('/admin/skills', [SkillController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/skills/categories', [SkillController::class, 'storeCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/skills/categories/{id}/delete', [SkillController::class, 'deleteCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/skills', [SkillController::class, 'storeSkill'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/skills/{id}/delete', [SkillController::class, 'deleteSkill'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Admin Experience
    $router->get('/admin/experience', [ExperienceController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/experience', [ExperienceController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->get('/admin/experience/{id}/edit', [ExperienceController::class, 'edit'], [AuthMiddleware::class]);
    $router->post('/admin/experience/{id}/update', [ExperienceController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/experience/{id}/delete', [ExperienceController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Admin Messages
    $router->get('/admin/messages', [MessageController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/messages/{id}/status', [MessageController::class, 'updateStatus'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/messages/{id}/delete', [MessageController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Admin Resume
    $router->get('/admin/resume', [ResumeAdminController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/resume/upload', [ResumeAdminController::class, 'upload'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/resume/{id}/delete', [ResumeAdminController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Admin Settings
    $router->get('/admin/profile', [SettingsController::class, 'profile'], [AuthMiddleware::class]);
    $router->post('/admin/profile', [SettingsController::class, 'updateProfile'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->get('/admin/social', [SettingsController::class, 'social'], [AuthMiddleware::class]);
    $router->post('/admin/social', [SettingsController::class, 'storeSocial'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/social/{id}/delete', [SettingsController::class, 'deleteSocial'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->get('/admin/account', [SettingsController::class, 'account'], [AuthMiddleware::class]);
    $router->post('/admin/account/password', [SettingsController::class, 'updatePassword'], [AuthMiddleware::class, CsrfMiddleware::class]);
};
