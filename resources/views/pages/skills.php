<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Skills</p>
            <h1>Technical Skills</h1>
            <p class="lead">Organized across backend engineering, databases, frontend fundamentals, web protocols, and development tools.</p>
        </div>

        <div class="grid-2">
            <?php foreach ($categories as $category): ?>
                <div class="card">
                    <h3><?= $e($category['name']) ?></h3>
                    <?php if (!empty($category['description'])): ?>
                        <p style="color: var(--text-secondary); margin-top: 0;"><?= $e($category['description']) ?></p>
                    <?php endif; ?>
                    <div class="tag-list">
                        <?php foreach ($category['skills'] as $skill): ?>
                            <span class="tag"><?= $e($skill['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
