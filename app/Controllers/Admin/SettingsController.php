<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\ProfileRepository;
use App\Repositories\SocialLinkRepository;
use App\Services\UploadService;
use App\Validators\Validator;

final class SettingsController extends AdminBaseController
{
    public function profile(Request $request): void
    {
        $profile = (new ProfileRepository())->get();
        $this->renderAdmin($request, 'admin/profile', [
            'profile' => $profile,
        ], 'Profile Settings — Admin | MIHIR PORTFOLIO');
    }

    public function updateProfile(Request $request): void
    {
        $repo = new ProfileRepository();
        $profileImagePath = null;

        $photo = $request->file('profile_photo');
        if ($photo && ($photo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $uploader = new UploadService();
            $upload = $uploader->uploadImage($photo, BASE_PATH . '/public/assets/uploads/profile', $this->appConfig['uploads']['image_max_bytes'] ?? 3145728);
            if (!$upload['ok']) {
                Session::flash('error', $upload['error']);
                Response::redirect('/admin/profile');
                return;
            }
            $profileImagePath = '/assets/uploads/profile/' . $upload['stored_filename'];
        }

        $repo->update([
            'site_name' => trim((string) $request->input('site_name', 'MIHIR PORTFOLIO')),
            'full_name' => trim((string) $request->input('full_name', 'Mihir Raval')),
            'professional_title' => trim((string) $request->input('professional_title', '')),
            'headline' => trim((string) $request->input('headline', '')),
            'short_intro' => trim((string) $request->input('short_intro', '')),
            'about_summary' => trim((string) $request->input('about_summary', '')),
            'location' => trim((string) $request->input('location', '')),
            'email' => trim((string) $request->input('email', '')),
            'phone' => trim((string) $request->input('phone', '')),
            'profile_image_path' => $profileImagePath,
            'meta_description' => trim((string) $request->input('meta_description', '')),
            'canonical_base_url' => Validator::validUrlOrNull((string) $request->input('canonical_base_url', '')) ?? '',
        ]);

        $this->auth->logActivity($this->auth->id(), 'profile_update', 'profile_settings', 1, 'Updated profile settings', $request->ip());
        Session::flash('success', 'Profile settings updated.');
        Response::redirect('/admin/profile');
    }

    public function social(Request $request): void
    {
        $links = (new SocialLinkRepository())->all(false);
        $this->renderAdmin($request, 'admin/social', [
            'links' => $links,
        ], 'Social Links — Admin | MIHIR PORTFOLIO');
    }

    public function storeSocial(Request $request): void
    {
        $platform = trim((string) $request->input('platform', ''));
        $label = trim((string) $request->input('label', $platform));
        $url = Validator::validUrlOrNull((string) $request->input('url', ''));

        if ($platform === '' || $url === null) {
            Session::flash('error', 'Valid platform name and HTTP/HTTPS URL are required.');
            Response::redirect('/admin/social');
            return;
        }

        $id = (new SocialLinkRepository())->create([
            'platform' => $platform,
            'label' => $label,
            'url' => $url,
            'icon_key' => strtolower(trim((string) $request->input('icon_key', $platform))),
            'display_order' => (int) $request->input('display_order', 0),
            'is_active' => true,
        ]);

        $this->auth->logActivity($this->auth->id(), 'social_create', 'social_links', $id, 'Added social link: ' . $platform, $request->ip());
        Session::flash('success', 'Social link added.');
        Response::redirect('/admin/social');
    }

    public function deleteSocial(Request $request, string $id): void
    {
        (new SocialLinkRepository())->delete((int) $id);
        $this->auth->logActivity($this->auth->id(), 'social_delete', 'social_links', (int) $id, 'Removed social link', $request->ip());
        Session::flash('success', 'Social link removed.');
        Response::redirect('/admin/social');
    }

    public function account(Request $request): void
    {
        $this->renderAdmin($request, 'admin/account', [], 'Account Settings — Admin | MIHIR PORTFOLIO');
    }

    public function updatePassword(Request $request): void
    {
        $current = (string) $request->input('current_password', '');
        $new = (string) $request->input('new_password', '');
        $confirm = (string) $request->input('confirm_password', '');

        $pwdError = Validator::strongPassword($new);
        if ($pwdError !== null) {
            Session::flash('error', $pwdError);
            Response::redirect('/admin/account');
            return;
        }

        if ($new !== $confirm) {
            Session::flash('error', 'New password confirmation does not match.');
            Response::redirect('/admin/account');
            return;
        }

        $result = $this->auth->changePassword((int) $this->auth->id(), $current, $new, $request->ip());
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::redirect('/admin/account');
            return;
        }

        Session::flash('success', 'Password changed successfully.');
        Response::redirect('/admin/account');
    }
}
