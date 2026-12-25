<h1><?= $editing ? 'Edit Experience' : 'Experience Management' ?></h1>

<div class="card" style="margin-bottom: 2rem;">
    <h3><?= $editing ? 'Update Experience' : 'Add Experience' ?></h3>
    <form method="post" action="<?= $editing ? '/admin/experience/' . (int) $editing['id'] . '/update' : '/admin/experience' ?>">
        <?= \App\Services\CsrfService::field('admin_exp') ?>
        <input type="hidden" name="_csrf_form" value="admin_exp">

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" required value="<?= $e($editing['position'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Company</label>
                <input type="text" name="company" class="form-control" required value="<?= $e($editing['company'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Employment Type</label>
                <input type="text" name="employment_type" class="form-control" value="<?= $e($editing['employment_type'] ?? 'Internship') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Location (optional)</label>
                <input type="text" name="location" class="form-control" value="<?= $e($editing['location'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Summary</label>
            <textarea name="summary" class="form-control" style="min-height: 80px;"><?= $e($editing['summary'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Responsibilities &amp; Tools (one per line)</label>
            <textarea name="responsibilities" class="form-control"><?= $e(implode("\n", $editing['responsibilities'] ?? [])) ?></textarea>
        </div>

        <div class="btn-group" style="margin-bottom: 1rem;">
            <label style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <input type="checkbox" name="is_published" value="1" <?= !isset($editing) || !empty($editing['is_published']) ? 'checked' : '' ?>> Published
            </label>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Save Changes' : 'Add Experience' ?></button>
            <?php if ($editing): ?>
                <a href="/admin/experience" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <h3>Saved Experience Entries</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Position</th>
                <th>Company</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($experiences as $exp): ?>
                <tr>
                    <td><strong><?= $e($exp['position']) ?></strong></td>
                    <td><?= $e($exp['company']) ?></td>
                    <td class="btn-group">
                        <a href="/admin/experience/<?= (int) $exp['id'] ?>/edit" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="post" action="/admin/experience/<?= (int) $exp['id'] ?>/delete" onsubmit="return confirm('Delete this experience?');">
                            <?= \App\Services\CsrfService::field('admin_exp_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_exp_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
