<?php
$images = $project['images'] ?? [];
$primaryImage = $images[0]['image_path'] ?? '/assets/images/project-placeholder.svg';
$primaryAlt = $images[0]['alt_text'] ?? ($project['title'] . ' preview');
$galleryPayload = array_map(static fn (array $img): array => [
    'src' => $img['image_path'],
    'alt' => $img['alt_text'],
    'caption' => $img['caption'] ?: $img['alt_text'],
], $images);
if (empty($galleryPayload)) {
    $galleryPayload[] = [
        'src' => $primaryImage,
        'alt' => $primaryAlt,
        'caption' => $primaryAlt,
    ];
}
?>
<article class="card">
    <button
        type="button"
        class="project-card-thumb gallery-trigger"
        data-gallery-images="<?= $e(json_encode($galleryPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>"
        data-gallery-index="0"
        aria-label="Open <?= $e($project['title']) ?> screenshot gallery"
    >
        <img src="<?= $e($primaryImage) ?>" alt="<?= $e($primaryAlt) ?>" loading="lazy" width="1280" height="800">
        <?php if (count($images) > 1): ?>
            <span class="gallery-count-badge"><?= count($images) ?> photos</span>
        <?php endif; ?>
    </button>
    <div class="card-body">
        <div class="project-category"><?= $e($project['category']) ?></div>
        <h3><?= $e($project['title']) ?></h3>
        <p><?= $e($project['summary']) ?></p>

        <?php if (!empty($project['tech_list'])): ?>
            <div class="tag-list" aria-label="Technologies used">
                <?php foreach ($project['tech_list'] as $tech): ?>
                    <span class="tag"><?= $e($tech) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-footer btn-group">
        <?php if (!empty($project['live_url'])): ?>
            <a href="<?= $e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Live Demo</a>
        <?php endif; ?>
        <?php if (!empty($project['github_url'])): ?>
            <a href="<?= $e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">GitHub</a>
        <?php endif; ?>
        <a href="/projects/<?= $e($project['slug']) ?>" class="btn btn-secondary btn-sm">Project Details</a>
    </div>
</article>
