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
    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <script src="/assets/js/app.js"></script>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="/admin" class="brand">
                <span class="brand-mark">M</span>
                <span>ADMIN PANEL</span>
            </a>

            <ul class="admin-nav">
                <li><a href="/admin" class="<?= $currentPath === '/admin' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="/admin/projects" class="<?= str_starts_with($currentPath, '/admin/projects') ? 'active' : '' ?>">Projects</a></li>
                <li><a href="/admin/skills" class="<?= str_starts_with($currentPath, '/admin/skills') ? 'active' : '' ?>">Skills</a></li>
                <li><a href="/admin/experience" class="<?= str_starts_with($currentPath, '/admin/experience') ? 'active' : '' ?>">Experience</a></li>
                <li>
                    <a href="/admin/messages" class="<?= str_starts_with($currentPath, '/admin/messages') ? 'active' : '' ?>">
                        <span>Messages</span>
                        <?php if (($unreadCount ?? 0) > 0): ?>
                            <span class="badge badge-unread"><?= (int) $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li><a href="/admin/resume" class="<?= str_starts_with($currentPath, '/admin/resume') ? 'active' : '' ?>">Resume PDF</a></li>
                <li><a href="/admin/profile" class="<?= str_starts_with($currentPath, '/admin/profile') ? 'active' : '' ?>">Profile Settings</a></li>
                <li><a href="/admin/social" class="<?= str_starts_with($currentPath, '/admin/social') ? 'active' : '' ?>">Social Links</a></li>
                <li><a href="/admin/account" class="<?= str_starts_with($currentPath, '/admin/account') ? 'active' : '' ?>">Account Security</a></li>
            </ul>

            <div style="margin-top: auto; display: flex; flex-direction: column; gap: 0.6rem;">
                <a href="/" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">View Public Site</a>
                <form method="post" action="/admin/logout">
                    <?= \App\Services\CsrfService::field('admin_logout') ?>
                    <input type="hidden" name="_csrf_form" value="admin_logout">
                    <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">Logout</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <div class="admin-topbar">
                <div>
                    <div style="font-size: 0.84rem; color: var(--text-muted);">Signed in as <?= $e($currentAdmin['name'] ?? 'Admin') ?></div>
                </div>
                <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Switch theme">
                    <span class="theme-label">Dark</span>
                </button>
            </div>

            <?php if ($flashSuccess): ?>
                <div class="alert alert-success"><?= $e($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-error"><?= $e($flashError) ?></div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
</body>
</html>
