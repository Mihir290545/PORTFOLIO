<h1><?= $editing ? 'Edit Project: ' . $e($editing['title']) : 'Projects Management' ?></h1>

<div class="card" style="margin-bottom: 2rem;">
    <h3><?= $editing ? 'Update Project' : 'Add New Project' ?></h3>
    <form method="post" action="<?= $editing ? '/admin/projects/' . (int) $editing['id'] . '/update' : '/admin/projects' ?>">
        <?= \App\Services\CsrfService::field('admin_project') ?>
        <input type="hidden" name="_csrf_form" value="admin_project">

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Project Title</label>
                <input type="text" name="title" class="form-control" required value="<?= $e($editing['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Slug (optional)</label>
                <input type="text" name="slug" class="form-control" value="<?= $e($editing['slug'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" required value="<?= $e($editing['category'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Technologies (comma-separated)</label>
                <input type="text" name="tech_stack" class="form-control" required value="<?= $e($editing['tech_stack'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Live Demo URL</label>
                <input type="url" name="live_url" class="form-control" value="<?= $e($editing['live_url'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">GitHub Repository URL (leave blank if unverified)</label>
                <input type="url" name="github_url" class="form-control" value="<?= $e($editing['github_url'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Summary</label>
            <textarea name="summary" class="form-control" style="min-height: 80px;" required><?= $e($editing['summary'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Full Description</label>
            <textarea name="description" class="form-control" required><?= $e($editing['description'] ?? '') ?></textarea>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Features (one per line)</label>
                <textarea name="features" class="form-control"><?= $e(implode("\n", $editing['features'] ?? [])) ?></textarea>
            </div>
            <div>
                <div class="form-group">
                    <label class="form-label">Challenges</label>
                    <textarea name="challenges" class="form-control" style="min-height: 80px;"><?= $e($editing['challenges'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Implementation Details</label>
                    <textarea name="implementation_details" class="form-control" style="min-height: 80px;"><?= $e($editing['implementation_details'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="btn-group" style="margin-bottom: 1rem;">
            <label style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <input type="checkbox" name="is_featured" value="1" <?= !isset($editing) || !empty($editing['is_featured']) ? 'checked' : '' ?>> Featured
            </label>
            <label style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <input type="checkbox" name="is_published" value="1" <?= !isset($editing) || !empty($editing['is_published']) ? 'checked' : '' ?>> Published
            </label>
            <label style="display: inline-flex; align-items: center; gap: 0.4rem;">
                Order: <input type="number" name="display_order" class="form-control" style="width: 80px; padding: 0.3rem;" value="<?= (int) ($editing['display_order'] ?? 0) ?>">
            </label>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save Changes' : 'Create Project' ?></button>
            <?php if ($editing): ?>
                <a href="/admin/projects" class="btn btn-secondary">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php if ($editing): ?>
<div class="card" style="margin-bottom: 2rem;">
    <h3>Project Screenshots</h3>
    <form method="post" action="/admin/projects/<?= (int) $editing['id'] ?>/images" enctype="multipart/form-data" style="margin-bottom: 1.5rem;">
        <?= \App\Services\CsrfService::field('admin_project_img') ?>
        <input type="hidden" name="_csrf_form" value="admin_project_img">
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Screenshot Image (JPG/PNG/WEBP, max 3MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alt Text</label>
                <input type="text" name="alt_text" class="form-control" value="<?= $e($editing['title']) ?> screenshot">
            </div>
        </div>
        <label style="display: inline-flex; align-items: center; gap: 0.4rem; margin-bottom: 1rem;">
            <input type="checkbox" name="is_primary" value="1"> Set as primary thumbnail
        </label>
        <div>
            <button type="submit" class="btn btn-secondary btn-sm">Upload Screenshot</button>
        </div>
    </form>

    <?php if (!empty($editing['images'])): ?>
        <div class="grid-3">
            <?php foreach ($editing['images'] as $img): ?>
                <div class="card" style="padding: 0.75rem;">
                    <img src="<?= $e($img['image_path']) ?>" alt="<?= $e($img['alt_text']) ?>" style="border-radius: 6px; margin-bottom: 0.5rem; aspect-ratio: 16/9; object-fit: cover;">
                    <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                        <?php if (!empty($img['is_primary'])): ?>
                            <span class="badge badge-unread">Primary Thumbnail</span>
                        <?php else: ?>
                            <span class="badge">Gallery Image</span>
                        <?php endif; ?>
                    </div>
                    <form method="post" action="/admin/projects/<?= (int) $editing['id'] ?>/images/<?= (int) $img['id'] ?>/order" class="btn-group" style="margin-bottom: 0.5rem;">
                        <?= \App\Services\CsrfService::field('admin_project_img_ord') ?>
                        <input type="hidden" name="_csrf_form" value="admin_project_img_ord">
                        <input type="number" name="display_order" value="<?= (int) $img['display_order'] ?>" class="form-control" style="width: 72px; padding: 0.28rem 0.45rem;" aria-label="Display order">
                        <button type="submit" class="btn btn-secondary btn-sm">Save Order</button>
                    </form>
                    <div class="btn-group">
                        <?php if (empty($img['is_primary'])): ?>
                            <form method="post" action="/admin/projects/<?= (int) $editing['id'] ?>/images/<?= (int) $img['id'] ?>/primary">
                                <?= \App\Services\CsrfService::field('admin_project_img_pri') ?>
                                <input type="hidden" name="_csrf_form" value="admin_project_img_pri">
                                <button type="submit" class="btn btn-primary btn-sm">Set Primary</button>
                            </form>
                        <?php endif; ?>
                        <form method="post" action="/admin/projects/<?= (int) $editing['id'] ?>/images/<?= (int) $img['id'] ?>/delete">
                            <?= \App\Services\CsrfService::field('admin_project_img_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_project_img_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="card">
    <h3>Existing Projects</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $p): ?>
                <tr>
                    <td><strong><?= $e($p['title']) ?></strong></td>
                    <td><?= $e($p['category']) ?></td>
                    <td><span class="badge"><?= !empty($p['is_published']) ? 'Published' : 'Draft' ?></span></td>
                    <td class="btn-group">
                        <a href="/admin/projects/<?= (int) $p['id'] ?>/edit" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="post" action="/admin/projects/<?= (int) $p['id'] ?>/delete" onsubmit="return confirm('Delete this project?');">
                            <?= \App\Services\CsrfService::field('admin_project_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_project_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
