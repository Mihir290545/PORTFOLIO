<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">About</p>
            <h1><?= $e($profile['full_name']) ?></h1>
            <p class="lead"><?= $e($profile['professional_title']) ?> based in <?= $e($profile['location']) ?>.</p>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3>Professional Summary</h3>
                <p style="color: var(--text-secondary);"><?= $e($profile['about_summary']) ?></p>
            </div>

            <div class="card">
                <h3>Core Focus Areas</h3>
                <ul class="feature-list">
                    <li><strong>Programming Problem Solving:</strong> Breaking down application requirements into clean, maintainable logic.</li>
                    <li><strong>Practical Application Development:</strong> Building end-to-end web applications with structured workflows and validation.</li>
                    <li><strong>Backend Engineering:</strong> Designing server-side PHP architectures, authentication, and REST-style endpoints.</li>
                    <li><strong>Database Management:</strong> Structuring normalized MySQL schemas, writing reliable SQL queries, and ensuring data integrity with PDO.</li>
                </ul>
            </div>
        </div>

        <div class="btn-group" style="margin-top: 2rem;">
            <a href="/projects" class="btn btn-primary">View Projects</a>
            <a href="/resume" target="_blank" rel="noopener" class="btn btn-secondary">Resume</a>
            <a href="/contact" class="btn btn-secondary">Get in Touch</a>
        </div>
    </div>
</section>
