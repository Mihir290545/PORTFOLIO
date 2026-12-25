<h1>Social Links</h1>

<div class="card" style="margin-bottom: 2rem;">
    <h3>Add Social Link</h3>
    <form method="post" action="/admin/social">
        <?= \App\Services\CsrfService::field('admin_social_add') ?>
        <input type="hidden" name="_csrf_form" value="admin_social_add">

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Platform</label>
                <input type="text" name="platform" class="form-control" required placeholder="e.g. GitHub">
            </div>
            <div class="form-group">
                <label class="form-label">Display Label</label>
                <input type="text" name="label" class="form-control" required placeholder="e.g. GitHub">
            </div>
            <div class="form-group">
                <label class="form-label">URL</label>
                <input type="url" name="url" class="form-control" required placeholder="https://...">
            </div>
            <div class="form-group">
                <label class="form-label">Order</label>
                <input type="number" name="display_order" class="form-control" value="0">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Add Link</button>
    </form>
</div>

<div class="card">
    <h3>Configured Links</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Platform</th>
                <th>Label</th>
                <th>URL</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($links as $link): ?>
                <tr>
                    <td><strong><?= $e($link['platform']) ?></strong></td>
                    <td><?= $e($link['label']) ?></td>
                    <td><a href="<?= $e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= $e($link['url']) ?></a></td>
                    <td>
                        <form method="post" action="/admin/social/<?= (int) $link['id'] ?>/delete" onsubmit="return confirm('Delete this social link?');">
                            <?= \App\Services\CsrfService::field('admin_social_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_social_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
