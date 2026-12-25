<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Helpers\Str;
use App\Repositories\ProjectRepository;
use App\Services\UploadService;
use App\Validators\Validator;

final class ProjectController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $projects = (new ProjectRepository())->all(false);
        $this->renderAdmin($request, 'admin/projects', [
            'projects' => $projects,
            'editing' => null,
        ], 'Projects — Admin | MIHIR PORTFOLIO');
    }

    public function edit(Request $request, string $id): void
    {
        $repo = new ProjectRepository();
        $editing = $repo->find((int) $id);
        if (!$editing) {
            Session::flash('error', 'Project not found.');
            Response::redirect('/admin/projects');
            return;
        }

        $this->renderAdmin($request, 'admin/projects', [
            'projects' => $repo->all(false),
            'editing' => $editing,
        ], 'Edit Project — Admin | MIHIR PORTFOLIO');
    }

    public function store(Request $request): void
    {
        $data = $this->extractProjectData($request);
        if ($data['title'] === '' || $data['category'] === '' || $data['summary'] === '') {
            Session::flash('error', 'Title, category, and summary are required.');
            Response::redirect('/admin/projects');
            return;
        }

        $repo = new ProjectRepository();
        $id = $repo->create($data);
        $this->auth->logActivity($this->auth->id(), 'project_create', 'projects', $id, 'Created project: ' . $data['title'], $request->ip());

        Session::flash('success', 'Project created successfully.');
        Response::redirect('/admin/projects');
    }

    public function update(Request $request, string $id): void
    {
        $projectId = (int) $id;
        $repo = new ProjectRepository();
        if (!$repo->find($projectId)) {
            Session::flash('error', 'Project not found.');
            Response::redirect('/admin/projects');
            return;
        }

        $data = $this->extractProjectData($request);
        if ($data['title'] === '' || $data['category'] === '' || $data['summary'] === '') {
            Session::flash('error', 'Title, category, and summary are required.');
            Response::redirect('/admin/projects/' . $projectId . '/edit');
            return;
        }

        $repo->update($projectId, $data);
        $this->auth->logActivity($this->auth->id(), 'project_update', 'projects', $projectId, 'Updated project: ' . $data['title'], $request->ip());

        Session::flash('success', 'Project updated successfully.');
        Response::redirect('/admin/projects/' . $projectId . '/edit');
    }

    public function delete(Request $request, string $id): void
    {
        $projectId = (int) $id;
        $repo = new ProjectRepository();
        $project = $repo->find($projectId);
        if ($project) {
            $repo->delete($projectId);
            $this->auth->logActivity($this->auth->id(), 'project_delete', 'projects', $projectId, 'Deleted project: ' . $project['title'], $request->ip());
            Session::flash('success', 'Project deleted.');
        }
        Response::redirect('/admin/projects');
    }

    public function uploadImage(Request $request, string $id): void
    {
        $projectId = (int) $id;
        $repo = new ProjectRepository();
        $project = $repo->find($projectId);
        if (!$project) {
            Session::flash('error', 'Project not found.');
            Response::redirect('/admin/projects');
            return;
        }

        $file = $request->file('image');
        if (!$file) {
            Session::flash('error', 'Please select an image file.');
            Response::redirect('/admin/projects/' . $projectId . '/edit');
            return;
        }

        $uploader = new UploadService();
        $result = $uploader->uploadImage($file, BASE_PATH . '/public/assets/uploads/projects', $this->appConfig['uploads']['image_max_bytes'] ?? 3145728);
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::redirect('/admin/projects/' . $projectId . '/edit');
            return;
        }

        $alt = trim((string) $request->input('alt_text', $project['title'] . ' screenshot'));
        $isPrimary = (bool) $request->input('is_primary', false);
        $publicPath = '/assets/uploads/projects/' . $result['stored_filename'];

        $repo->addImage($projectId, $publicPath, $alt, $isPrimary);
        $this->auth->logActivity($this->auth->id(), 'project_image_upload', 'projects', $projectId, 'Uploaded screenshot', $request->ip());

        Session::flash('success', 'Screenshot uploaded.');
        Response::redirect('/admin/projects/' . $projectId . '/edit');
    }

    public function deleteImage(Request $request, string $id, string $imageId): void
    {
        $repo = new ProjectRepository();
        $path = $repo->deleteImage((int) $imageId);
        if ($path !== null) {
            $full = BASE_PATH . '/public' . $path;
            if (is_file($full)) {
                @unlink($full);
            }
            Session::flash('success', 'Screenshot removed.');
        }
        Response::redirect('/admin/projects/' . (int) $id . '/edit');
    }

    public function setPrimaryImage(Request $request, string $id, string $imageId): void
    {
        (new ProjectRepository())->setPrimaryImage((int) $id, (int) $imageId);
        $this->auth->logActivity($this->auth->id(), 'project_image_primary', 'projects', (int) $id, 'Updated primary screenshot', $request->ip());
        Session::flash('success', 'Primary thumbnail updated.');
        Response::redirect('/admin/projects/' . (int) $id . '/edit');
    }

    public function updateImageOrder(Request $request, string $id, string $imageId): void
    {
        $order = (int) $request->input('display_order', 0);
        (new ProjectRepository())->updateImageOrder((int) $id, (int) $imageId, $order);
        Session::flash('success', 'Screenshot order updated.');
        Response::redirect('/admin/projects/' . (int) $id . '/edit');
    }

    private function extractProjectData(Request $request): array
    {
        $title = trim((string) $request->input('title', ''));
        $slugInput = trim((string) $request->input('slug', ''));
        $slug = $slugInput !== '' ? Str::slug($slugInput) : Str::slug($title);

        $featuresRaw = (string) $request->input('features', '');
        $features = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $featuresRaw) ?: [])));

        return [
            'title' => $title,
            'slug' => $slug,
            'category' => trim((string) $request->input('category', '')),
            'tech_stack' => trim((string) $request->input('tech_stack', '')),
            'summary' => trim((string) $request->input('summary', '')),
            'description' => trim((string) $request->input('description', '')),
            'features' => $features,
            'challenges' => trim((string) $request->input('challenges', '')) ?: null,
            'implementation_details' => trim((string) $request->input('implementation_details', '')) ?: null,
            'live_url' => Validator::validUrlOrNull((string) $request->input('live_url', '')),
            'github_url' => Validator::validUrlOrNull((string) $request->input('github_url', '')),
            'is_featured' => (bool) $request->input('is_featured', false),
            'is_published' => (bool) $request->input('is_published', false),
            'display_order' => (int) $request->input('display_order', 0),
        ];
    }
}
