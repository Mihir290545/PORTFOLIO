<section class="section">
    <div class="container">
        <div style="margin-bottom: 1.5rem;">
            <a href="/projects">&larr; Back to Projects</a>
        </div>

        <div class="section-header">
            <p class="eyebrow"><?= $e($project['category']) ?></p>
            <h1><?= $e($project['title']) ?></h1>
            <p class="lead"><?= $e($project['summary']) ?></p>
        </div>

        <div class="btn-group" style="margin-bottom: 2rem;">
            <?php if (!empty($project['live_url'])): ?>
                <a href="<?= $e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Live Demo</a>
            <?php endif; ?>
            <?php if (!empty($project['github_url'])): ?>
                <a href="<?= $e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">GitHub Source Code</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($project['images'])): ?>
            <?php
            $galleryPayload = array_map(static fn (array $img): array => [
                'src' => $img['image_path'],
                'alt' => $img['alt_text'],
                'caption' => $img['caption'] ?: $img['alt_text'],
            ], $project['images']);
            $galleryJson = json_encode($galleryPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            ?>
            <div class="grid-2" style="margin-bottom: 2.5rem;">
                <?php foreach ($project['images'] as $idx => $img): ?>
                    <figure class="card" style="padding: 0; overflow: hidden;">
                        <button
                            type="button"
                            class="gallery-trigger detail-gallery-btn"
                            data-gallery-images="<?= $e($galleryJson) ?>"
                            data-gallery-index="<?= (int) $idx ?>"
                            aria-label="View <?= $e($img['alt_text']) ?> in lightbox"
                        >
                            <img src="<?= $e($img['image_path']) ?>" alt="<?= $e($img['alt_text']) ?>" loading="lazy" width="1280" height="800">
                        </button>
                        <?php if (!empty($img['caption'])): ?>
                            <figcaption style="padding: 0.75rem 1rem; font-size: 0.88rem; color: var(--text-secondary); border-top: 1px solid var(--border-color);">
                                <?= $e($img['caption']) ?>
                            </figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 2.5rem;">
                <img src="/assets/images/project-placeholder.svg" alt="<?= $e($project['title']) ?> preview placeholder" loading="lazy">
            </div>
        <?php endif; ?>

        <div class="grid-2">
            <div class="card">
                <h3>Overview &amp; Description</h3>
                <p style="color: var(--text-secondary);"><?= nl2br($e($project['description'])) ?></p>

                <?php if (!empty($project['tech_list'])): ?>
                    <h4 style="margin-top: 1.5rem;">Technologies Used</h4>
                    <div class="tag-list">
                        <?php foreach ($project['tech_list'] as $tech): ?>
                            <span class="tag"><?= $e($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Key Features</h3>
                <?php if (!empty($project['features'])): ?>
                    <ul class="feature-list">
                        <?php foreach ($project['features'] as $feature): ?>
                            <li><?= $e($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($project['challenges'])): ?>
                    <h4 style="margin-top: 1.5rem;">Challenges</h4>
                    <p style="color: var(--text-secondary);"><?= nl2br($e($project['challenges'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['implementation_details'])): ?>
                    <h4 style="margin-top: 1.5rem;">Implementation Details</h4>
                    <p style="color: var(--text-secondary);"><?= nl2br($e($project['implementation_details'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
