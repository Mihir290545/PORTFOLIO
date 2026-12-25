<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ExperienceRepository;

final class ExperienceController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $experiences = (new ExperienceRepository())->all(false);
        $this->renderAdmin($request, 'admin/experience', [
            'experiences' => $experiences,
            'editing' => null,
        ], 'Experience — Admin | MIHIR PORTFOLIO');
    }

    public function edit(Request $request, string $id): void
    {
        $repo = new ExperienceRepository();
        $editing = $repo->find((int) $id);
        if (!$editing) {
            Session::flash('error', 'Experience entry not found.');
            Response::redirect('/admin/experience');
            return;
        }
        $this->renderAdmin($request, 'admin/experience', [
            'experiences' => $repo->all(false),
            'editing' => $editing,
        ], 'Edit Experience — Admin | MIHIR PORTFOLIO');
    }

    public function store(Request $request): void
    {
        $data = $this->extractData($request);
        if ($data['position'] === '' || $data['company'] === '') {
            Session::flash('error', 'Position and company are required.');
            Response::redirect('/admin/experience');
            return;
        }

        $id = (new ExperienceRepository())->create($data);
        $this->auth->logActivity($this->auth->id(), 'experience_create', 'experiences', $id, 'Added experience: ' . $data['position'], $request->ip());
        Session::flash('success', 'Experience added.');
        Response::redirect('/admin/experience');
    }

    public function update(Request $request, string $id): void
    {
        $expId = (int) $id;
        $data = $this->extractData($request);
        if ($data['position'] === '' || $data['company'] === '') {
            Session::flash('error', 'Position and company are required.');
            Response::redirect('/admin/experience/' . $expId . '/edit');
            return;
        }

        (new ExperienceRepository())->update($expId, $data);
        $this->auth->logActivity($this->auth->id(), 'experience_update', 'experiences', $expId, 'Updated experience: ' . $data['position'], $request->ip());
        Session::flash('success', 'Experience updated.');
        Response::redirect('/admin/experience');
    }

    public function delete(Request $request, string $id): void
    {
        (new ExperienceRepository())->delete((int) $id);
        $this->auth->logActivity($this->auth->id(), 'experience_delete', 'experiences', (int) $id, 'Deleted experience', $request->ip());
        Session::flash('success', 'Experience removed.');
        Response::redirect('/admin/experience');
    }

    private function extractData(Request $request): array
    {
        $respRaw = (string) $request->input('responsibilities', '');
        $responsibilities = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $respRaw) ?: [])));

        return [
            'position' => trim((string) $request->input('position', '')),
            'company' => trim((string) $request->input('company', '')),
            'location' => trim((string) $request->input('location', '')) ?: null,
            'employment_type' => trim((string) $request->input('employment_type', 'Internship')),
            'summary' => trim((string) $request->input('summary', '')) ?: null,
            'responsibilities' => $responsibilities,
            'display_order' => (int) $request->input('display_order', 0),
            'is_published' => (bool) $request->input('is_published', false),
        ];
    }
}
