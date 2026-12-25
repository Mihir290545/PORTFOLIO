<?php
$flashError = \App\Core\Session::pullFlash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <script src="/assets/js/app.js"></script>
</head>
<body>
    <div class="auth-page">
        <div class="card auth-card">
            <p class="eyebrow">First-Time Setup</p>
            <h1 style="font-size: 1.55rem;">Create Administrator Account</h1>
            <p style="color: var(--text-secondary); font-size: 0.92rem;">
                This setup page is available only because no administrator exists yet. Once created, this route is permanently disabled.
            </p>

            <?php if ($flashError): ?>
                <div class="alert alert-error"><?= $e($flashError) ?></div>
            <?php endif; ?>

            <form method="post" action="/admin/setup">
                <?= \App\Services\CsrfService::field('admin_setup') ?>
                <input type="hidden" name="_csrf_form" value="admin_setup">

                <div class="form-group">
                    <label for="setup-name" class="form-label">Full Name</label>
                    <input type="text" id="setup-name" name="name" class="form-control" required value="Mihir Raval">
                </div>

                <div class="form-group">
                    <label for="setup-email" class="form-label">Admin Email</label>
                    <input type="email" id="setup-email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="setup-password" class="form-label">Strong Password</label>
                    <input type="password" id="setup-password" name="password" class="form-control" required minlength="10">
                    <small style="color: var(--text-muted);">Min 10 chars, uppercase, lowercase, number, and special character.</small>
                </div>

                <div class="form-group">
                    <label for="setup-confirm" class="form-label">Confirm Password</label>
                    <input type="password" id="setup-confirm" name="password_confirmation" class="form-control" required minlength="10">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Complete Setup</button>
            </form>
        </div>
    </div>
</body>
</html>
