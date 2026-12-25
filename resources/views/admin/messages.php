<h1>Contact Messages</h1>

<div class="btn-group" style="margin-bottom: 1.5rem;">
    <a href="/admin/messages" class="btn btn-secondary btn-sm">All</a>
    <a href="/admin/messages?status=unread" class="btn btn-secondary btn-sm">Unread</a>
    <a href="/admin/messages?status=read" class="btn btn-secondary btn-sm">Read</a>
    <a href="/admin/messages?status=archived" class="btn btn-secondary btn-sm">Archived</a>
</div>

<?php if ($selected): ?>
<div class="card" style="margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
        <div>
            <span class="badge <?= $selected['status'] === 'unread' ? 'badge-unread' : '' ?>"><?= $e(ucfirst($selected['status'])) ?></span>
            <h3 style="margin-top: 0.5rem;"><?= $e($selected['subject']) ?></h3>
            <p style="color: var(--text-muted); font-size: 0.88rem;">
                From: <strong><?= $e($selected['name']) ?></strong> (&lt;<?= $e($selected['email']) ?>&gt;) &middot; <?= $e($selected['created_at']) ?>
            </p>
        </div>
        <a href="/admin/messages" class="btn btn-secondary btn-sm">Close</a>
    </div>
    <p style="white-space: pre-wrap; margin-top: 1rem;"><?= $e($selected['message']) ?></p>
</div>
<?php endif; ?>

<div class="card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>From</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $m): ?>
                <tr>
                    <td>
                        <strong><?= $e($m['name']) ?></strong><br>
                        <small style="color: var(--text-muted);"><?= $e($m['email']) ?></small>
                    </td>
                    <td><a href="/admin/messages?view=<?= (int) $m['id'] ?>"><?= $e($m['subject']) ?></a></td>
                    <td><span class="badge <?= $m['status'] === 'unread' ? 'badge-unread' : '' ?>"><?= $e(ucfirst($m['status'])) ?></span></td>
                    <td><?= $e($m['created_at']) ?></td>
                    <td class="btn-group">
                        <a href="/admin/messages?view=<?= (int) $m['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                        <form method="post" action="/admin/messages/<?= (int) $m['id'] ?>/status">
                            <?= \App\Services\CsrfService::field('admin_msg_status') ?>
                            <input type="hidden" name="_csrf_form" value="admin_msg_status">
                            <input type="hidden" name="status" value="<?= $m['status'] === 'unread' ? 'read' : 'unread' ?>">
                            <button type="submit" class="btn btn-secondary btn-sm">
                                <?= $m['status'] === 'unread' ? 'Mark Read' : 'Mark Unread' ?>
                            </button>
                        </form>
                        <form method="post" action="/admin/messages/<?= (int) $m['id'] ?>/status">
                            <?= \App\Services\CsrfService::field('admin_msg_arch') ?>
                            <input type="hidden" name="_csrf_form" value="admin_msg_arch">
                            <input type="hidden" name="status" value="archived">
                            <button type="submit" class="btn btn-secondary btn-sm">Archive</button>
                        </form>
                        <form method="post" action="/admin/messages/<?= (int) $m['id'] ?>/delete" onsubmit="return confirm('Delete this message?');">
                            <?= \App\Services\CsrfService::field('admin_msg_del') ?>
                            <input type="hidden" name="_csrf_form" value="admin_msg_del">
                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($messages)): ?>
                <tr><td colspan="5" style="color: var(--text-muted);">No messages found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
