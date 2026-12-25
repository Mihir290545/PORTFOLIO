<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\ResumeRepository;

final class ResumeController extends BaseController
{
    public function index(Request $request): void
    {
        $resume = (new ResumeRepository())->active();
        $fileExists = false;

        if ($resume) {
            $path = BASE_PATH . '/storage/resumes/' . basename((string) $resume['stored_filename']);
            $fileExists = is_file($path);
        }

        $this->render($request, 'pages/resume', [
            'resume' => $resume,
            'resumeFileExists' => $fileExists,
        ], 'Resume — Mihir Raval | MIHIR PORTFOLIO');
    }

    public function view(Request $request): void
    {
        $this->serveResume(true);
    }

    public function download(Request $request): void
    {
        $this->serveResume(false);
    }

    private function serveResume(bool $inline): void
    {
        $resume = (new ResumeRepository())->active();
        if (!$resume) {
            Response::html('<h1>Resume not available yet.</h1><p>Please check back later or upload a PDF via the admin panel.</p>', 404);
            return;
        }

        $path = BASE_PATH . '/storage/resumes/' . basename((string) $resume['stored_filename']);
        if (!is_file($path)) {
            Response::html('<h1>Resume file missing.</h1>', 404);
            return;
        }

        Response::file($path, (string) $resume['original_filename'], 'application/pdf', $inline);
    }
}
