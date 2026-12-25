<h1>Profile Settings</h1>

<div class="card">
    <form method="post" action="/admin/profile" enctype="multipart/form-data">
        <?= \App\Services\CsrfService::field('admin_profile') ?>
        <input type="hidden" name="_csrf_form" value="admin_profile">

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Site Name</label>
                <input type="text" name="site_name" class="form-control" required value="<?= $e($profile['site_name']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required value="<?= $e($profile['full_name']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Professional Title</label>
                <input type="text" name="professional_title" class="form-control" required value="<?= $e($profile['professional_title']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" required value="<?= $e($profile['location']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= $e($profile['email']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required value="<?= $e($profile['phone']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Homepage Headline</label>
            <input type="text" name="headline" class="form-control" required value="<?= $e($profile['headline']) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Short Introduction</label>
            <textarea name="short_intro" class="form-control" required><?= $e($profile['short_intro']) ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">About Summary</label>
            <textarea name="about_summary" class="form-control" required><?= $e($profile['about_summary']) ?></textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Profile Photograph (JPG/PNG/WEBP, max 3MB)</label>
                <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Canonical Base URL (after domain setup)</label>
                <input type="url" name="canonical_base_url" class="form-control" placeholder="https://yourdomain.com" value="<?= $e($profile['canonical_base_url'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">SEO Meta Description</label>
            <input type="text" name="meta_description" class="form-control" maxlength="300" value="<?= $e($profile['meta_description'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Save Profile Settings</button>
    </form>
</div>
