<h1>Dashboard Overview</h1>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-value"><?= (int) $stats['projects'] ?></div>
        <div class="stat-label">Projects</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int) $stats['skills'] ?></div>
        <div class="stat-label">Active Skills</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= (int) $stats['unread_messages'] ?></div>
        <div class="stat-label">Unread Messages</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['has_resume'] ? 'Active' : 'Missing' ?></div>
        <div class="stat-label">Resume PDF</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 2rem;">
    <div class="card">
        <h3>Quick Actions</h3>
        <div class="btn-group">
            <a href="/admin/projects" class="btn btn-primary btn-sm">Manage Projects</a>
            <a href="/admin/messages" class="btn btn-secondary btn-sm">View Messages (<?= (int) $stats['total_messages'] ?>)</a>
            <a href="/admin/resume" class="btn btn-secondary btn-sm">Upload Resume PDF</a>
        </div>
    </div>

    <div class="card">
        <h3>Active Resume</h3>
        <?php if ($activeResume): ?>
            <p style="margin: 0;"><strong><?= $e($activeResume['original_filename']) ?></strong></p>
            <p style="color: var(--text-muted); font-size: 0.86rem; margin-top: 0.35rem;">
                Uploaded: <?= $e($activeResume['created_at']) ?> &middot; <?= number_format(((int) $activeResume['file_size']) / 1024, 1) ?> KB
            </p>
        <?php else: ?>
            <p style="color: var(--text-muted); margin: 0;">No active resume PDF uploaded yet.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h3>Recent Activity Logs</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Time</th>
                <th>Action</th>
                <th>Details</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentLogs as $log): ?>
                <tr>
                    <td><?= $e($log['created_at']) ?></td>
                    <td><code><?= $e($log['action']) ?></code></td>
                    <td><?= $e($log['details']) ?></td>
                    <td><?= $e($log['ip_address']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($recentLogs)): ?>
                <tr><td colspan="4" style="color: var(--text-muted);">No activity recorded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
