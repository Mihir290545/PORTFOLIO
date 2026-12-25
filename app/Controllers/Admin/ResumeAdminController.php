<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ResumeRepository;
use App\Services\UploadService;

final class ResumeAdminController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $repo = new ResumeRepository();
        $this->renderAdmin($request, 'admin/resume', [
            'activeResume' => $repo->active(),
            'resumes' => $repo->all(),
        ], 'Resume Management — Admin | MIHIR PORTFOLIO');
    }

    public function upload(Request $request): void
    {
        $file = $request->file('resume');
        if (!$file) {
            Session::flash('error', 'Please choose a PDF file to upload.');
            Response::redirect('/admin/resume');
            return;
        }

        $uploader = new UploadService();
        $result = $uploader->uploadPdf(
            $file,
            BASE_PATH . '/storage/resumes',
            $this->appConfig['uploads']['resume_max_bytes'] ?? 5242880
        );

        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::redirect('/admin/resume');
            return;
        }

        $repo = new ResumeRepository();
        $id = $repo->setActiveUpload($result, (int) $this->auth->id());
        $this->auth->logActivity($this->auth->id(), 'resume_upload', 'resume_files', $id, 'Uploaded resume: ' . $result['original_filename'], $request->ip());

        Session::flash('success', 'Resume PDF uploaded and set as active.');
        Response::redirect('/admin/resume');
    }

    public function delete(Request $request, string $id): void
    {
        $repo = new ResumeRepository();
        $stored = $repo->delete((int) $id);
        if ($stored !== null) {
            $path = BASE_PATH . '/storage/resumes/' . basename($stored);
            if (is_file($path)) {
                @unlink($path);
            }
            $this->auth->logActivity($this->auth->id(), 'resume_delete', 'resume_files', (int) $id, 'Deleted resume file', $request->ip());
            Session::flash('success', 'Resume file deleted.');
        }
        Response::redirect('/admin/resume');
    }
}
