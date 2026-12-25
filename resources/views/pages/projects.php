<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Portfolio</p>
            <h1>Projects</h1>
            <p class="lead">Web applications built with PHP, MySQL, JavaScript, and REST APIs.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($projects as $project): ?>
                <?= \App\Core\View::partial('components/project-card', ['project' => $project]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
