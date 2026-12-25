<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Repositories\ActivityLogRepository;
use App\Repositories\MessageRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\ResumeRepository;
use App\Repositories\SkillRepository;

final class DashboardController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $projectsCount = (new ProjectRepository())->countAll();
        $skillsCount = (new SkillRepository())->countAll();
        $messageRepo = new MessageRepository();
        $unreadMessages = $messageRepo->countUnread();
        $totalMessages = $messageRepo->countAll();
        $activeResume = (new ResumeRepository())->active();
        $recentLogs = (new ActivityLogRepository())->recent(10);

        $this->renderAdmin($request, 'admin/dashboard', [
            'stats' => [
                'projects' => $projectsCount,
                'skills' => $skillsCount,
                'unread_messages' => $unreadMessages,
                'total_messages' => $totalMessages,
                'has_resume' => $activeResume !== null,
            ],
            'activeResume' => $activeResume,
            'recentLogs' => $recentLogs,
        ], 'Dashboard — Admin | MIHIR PORTFOLIO');
    }
}
