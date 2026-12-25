<?php
$flashSuccess = \App\Core\Session::pullFlash('success');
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
            <p class="eyebrow">Private Access</p>
            <h1 style="font-size: 1.55rem;">Admin Sign In</h1>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success"><?= $e($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-error"><?= $e($flashError) ?></div>
            <?php endif; ?>

            <form method="post" action="/admin/login">
                <?= \App\Services\CsrfService::field('admin_login') ?>
                <input type="hidden" name="_csrf_form" value="admin_login">

                <div class="form-group">
                    <label for="login-email" class="form-label">Email</label>
                    <input type="email" id="login-email" name="email" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label for="login-password" class="form-label">Password</label>
                    <input type="password" id="login-password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
            </form>

            <div style="margin-top: 1.25rem; text-align: center;">
                <a href="/" style="font-size: 0.88rem;">&larr; Back to Public Portfolio</a>
            </div>
        </div>
    </div>
</body>
</html>
