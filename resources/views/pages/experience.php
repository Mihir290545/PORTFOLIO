<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Experience</p>
            <h1>Work Experience</h1>
            <p class="lead">Hands-on engineering experience building web interfaces, CRUD workflows, and API integrations.</p>
        </div>

        <div style="display: grid; gap: 1.5rem;">
            <?php foreach ($experiences as $exp): ?>
                <article class="card">
                    <div class="project-category"><?= $e($exp['employment_type'] ?: 'Internship') ?></div>
                    <h2><?= $e($exp['position']) ?></h2>
                    <p style="font-weight: 600; color: var(--text-secondary); margin-top: 0;">
                        <?= $e($exp['company']) ?>
                        <?php if (!empty($exp['location'])): ?>
                            &middot; <?= $e($exp['location']) ?>
                        <?php endif; ?>
                    </p>

                    <?php if (!empty($exp['summary'])): ?>
                        <p style="color: var(--text-secondary);"><?= nl2br($e($exp['summary'])) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($exp['responsibilities'])): ?>
                        <h4>Responsibilities &amp; Tools</h4>
                        <ul class="feature-list">
                            <?php foreach ($exp['responsibilities'] as $item): ?>
                                <li><?= $e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
