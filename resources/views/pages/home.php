<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-title-tag"><?= $e($profile['professional_title']) ?></span>
            <h1><?= $e($profile['headline']) ?></h1>
            <p class="lead"><?= $e($profile['short_intro']) ?></p>

            <div class="hero-meta">
                <span>Location: <?= $e($profile['location']) ?></span>
                <span>Email: <a href="mailto:<?= $e($profile['email']) ?>"><?= $e($profile['email']) ?></a></span>
            </div>

            <div class="btn-group">
                <a href="/projects" class="btn btn-primary">View Projects</a>
                <a href="/resume" target="_blank" rel="noopener" class="btn btn-secondary">Resume</a>
                <a href="/contact" class="btn btn-secondary">Contact Me</a>
            </div>

            <div class="hero-socials" aria-label="Social and Direct Contact Links">
                <?php foreach ($socials as $social): ?>
                    <a href="<?= $e($social['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">
                        <?= $e($social['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <?php
            $heroPhotoPath = is_file(BASE_PATH . '/public/assets/images/mihir-raval.webp')
                ? '/assets/images/mihir-raval.webp'
                : ($profile['profile_image_path'] ?: '/assets/images/mihir-raval.jpg');
            ?>
            <div class="hero-photo-wrap">
                <img
                    src="<?= $e($heroPhotoPath) ?>"
                    alt="Mihir Raval - PHP Developer"
                    width="1024"
                    height="1024"
                    decoding="async"
                    fetchpriority="high"
                >
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Selected Work</p>
            <h2>Featured Projects</h2>
            <p class="lead">Practical web applications built with PHP, MySQL, JavaScript, and REST APIs.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($projects as $project): ?>
                <?= \App\Core\View::partial('components/project-card', ['project' => $project]) ?>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 2rem;">
            <a href="/projects" class="btn btn-secondary">Explore All Projects</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Technical Stack</p>
            <h2>Core Capabilities</h2>
            <p class="lead">Backend engineering, relational database design, and responsive frontend development.</p>
        </div>

        <div class="grid-2">
            <?php foreach ($skillCategories as $cat): ?>
                <div class="card">
                    <h3><?= $e($cat['name']) ?></h3>
                    <?php if (!empty($cat['description'])): ?>
                        <p style="color: var(--text-secondary); margin-top: 0;"><?= $e($cat['description']) ?></p>
                    <?php endif; ?>
                    <div class="tag-list">
                        <?php foreach ($cat['skills'] as $skill): ?>
                            <span class="tag"><?= $e($skill['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 2rem;">
            <a href="/skills" class="btn btn-secondary">View All Skills</a>
        </div>
    </div>
</section>

<?php if (!empty($experiences)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Experience</p>
            <h2>Practical Industry Experience</h2>
        </div>

        <?php $exp = $experiences[0]; ?>
        <div class="card">
            <div class="project-category"><?= $e($exp['employment_type'] ?? 'Internship') ?></div>
            <h3><?= $e($exp['position']) ?> — <?= $e($exp['company']) ?></h3>
            <?php if (!empty($exp['summary'])): ?>
                <p style="color: var(--text-secondary);"><?= $e($exp['summary']) ?></p>
            <?php endif; ?>
            <div class="tag-list">
                <?php foreach (array_slice($exp['responsibilities'] ?? [], 0, 8) as $item): ?>
                    <span class="tag"><?= $e($item) ?></span>
                <?php endforeach; ?>
            </div>
            <div style="margin-top: 1rem;">
                <a href="/experience" class="btn btn-secondary btn-sm">View Experience Details</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
