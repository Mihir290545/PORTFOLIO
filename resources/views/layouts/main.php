<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?></title>
    <meta name="description" content="<?= $e($metaDescription) ?>">
    <?php if (!empty($canonicalUrl)): ?>
        <link rel="canonical" href="<?= $e($canonicalUrl) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $e($pageTitle) ?>">
    <meta property="og:description" content="<?= $e($metaDescription) ?>">
    <?php if (!empty($canonicalUrl)): ?>
        <meta property="og:url" content="<?= $e($canonicalUrl) ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= $e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $e($metaDescription) ?>">

    <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <script src="/assets/js/app.js"></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand" aria-label="<?= $e($appName) ?> Home">
                <span class="brand-mark" aria-hidden="true">M</span>
                <span><?= $e($appName) ?></span>
            </a>

            <nav aria-label="Primary Navigation">
                <ul id="primary-nav-links" class="nav-links">
                    <li><a href="/" class="<?= $currentPath === '/' ? 'active' : '' ?>">Home</a></li>
                    <li><a href="/about" class="<?= $currentPath === '/about' ? 'active' : '' ?>">About</a></li>
                    <li><a href="/skills" class="<?= $currentPath === '/skills' ? 'active' : '' ?>">Skills</a></li>
                    <li><a href="/projects" class="<?= str_starts_with($currentPath, '/projects') ? 'active' : '' ?>">Projects</a></li>
                    <li><a href="/experience" class="<?= $currentPath === '/experience' ? 'active' : '' ?>">Experience</a></li>
                    <li><a href="/resume" target="_blank" rel="noopener" class="<?= $currentPath === '/resume' ? 'active' : '' ?>">Resume</a></li>
                    <li><a href="/contact" class="<?= $currentPath === '/contact' ? 'active' : '' ?>">Contact</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <button type="button" id="theme-toggle" class="theme-toggle" aria-label="Switch theme">
                    <span class="theme-label">Dark</span>
                </button>
                <button type="button" id="menu-toggle" class="menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav-links">
                    Menu
                </button>
            </div>
        </div>
    </header>

    <main id="main-content">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                &copy; <?= date('Y') ?> <?= $e($profile['full_name'] ?? 'Mihir Raval') ?> &middot; <?= $e($profile['location'] ?? 'Palanpur, Gujarat, India') ?>
            </div>
            <div class="footer-links">
                <a href="/projects">Projects</a>
                <a href="/resume" target="_blank" rel="noopener">Resume</a>
                <a href="/contact">Contact</a>
                <?php foreach ($socials as $social): ?>
                    <a href="<?= $e($social['url']) ?>" target="_blank" rel="noopener noreferrer"><?= $e($social['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </footer>
</body>
</html>
