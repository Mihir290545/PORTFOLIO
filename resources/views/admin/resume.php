<h1>Resume Management</h1>

<div class="card" style="margin-bottom: 2rem;">
    <h3>Upload New Resume PDF</h3>
    <p style="color: var(--text-secondary); font-size: 0.92rem;">
        Only PDF files up to 5 MB are accepted. Uploaded resumes are stored outside the public webroot in <code>storage/resumes/</code> and served securely.
    </p>
    <form method="post" action="/admin/resume/upload" enctype="multipart/form-data">
        <?= \App\Services\CsrfService::field('admin_resume_up') ?>
        <input type="hidden" name="_csrf_form" value="admin_resume_up">

        <div class="form-group">
            <label class="form-label">Select Resume PDF</label>
            <input type="file" name="resume" accept="application/pdf,.pdf" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload &amp; Set Active</button>
    </form>
</div>

<div class="card">
    <h3>Uploaded Resume History</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Filename</th>
                <th>Size</th>
                <th>Status</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resumes as $r): ?>
                <tr>
                    <td><strong><?= $e($r['original_filename']) ?></strong></td>
                    <td><?= number_format(((int) $r['file_size']) / 1024, 1) ?> KB</td>
                    <td>
                        <?php if (!empty($r['is_active'])): ?>
                            <span class="badge badge-unread">Active</span>
                        <?php else: ?>
                            <span class="badge">Previous</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $e($r['created_at']) ?></td>
                    <td class="btn-group">
                        <?php if (!empty($r['is_active'])): ?>
                            <a href="/resume/view" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Preview</a>
                        <?php endif; ?>
                        <form method="post" action="/admin/resume/<?= (int) $r['id'] ?>/delete" onsubmit="return confirm('Delete this resume file?');">
                            <?= \App\Services\CsrfService::field('admin_resume_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_resume_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($resumes)): ?>
                <tr><td colspan="5" style="color: var(--text-muted);">No resume PDF uploaded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
