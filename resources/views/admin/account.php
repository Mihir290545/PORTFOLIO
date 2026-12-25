<h1>Account Security</h1>

<div class="card" style="max-width: 560px;">
    <h3>Change Administrator Password</h3>
    <form method="post" action="/admin/account/password">
        <?= \App\Services\CsrfService::field('admin_pwd') ?>
        <input type="hidden" name="_csrf_form" value="admin_pwd">

        <div class="form-group">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" required minlength="10">
            <small style="color: var(--text-muted);">Min 10 characters with uppercase, lowercase, number, and special character.</small>
        </div>

        <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="10">
        </div>

        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
</div>
