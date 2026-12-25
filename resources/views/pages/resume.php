<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Curriculum Vitae</p>
            <h1>Resume</h1>
            <p class="lead">View or download Mihir Raval's resume PDF.</p>
        </div>

        <?php if ($resume && $resumeFileExists): ?>
            <div class="btn-group">
                <a href="/resume/view" target="_blank" rel="noopener" class="btn btn-primary">Open PDF in New Tab</a>
                <a href="/resume/download" class="btn btn-secondary">Download Resume (PDF)</a>
            </div>

            <div class="resume-viewer-box">
                <iframe
                    src="/resume/view"
                    class="resume-iframe"
                    title="Mihir Raval Resume PDF Preview"
                ></iframe>
            </div>
            <p style="margin-top: 0.75rem; font-size: 0.88rem; color: var(--text-muted);">
                File: <?= $e($resume['original_filename']) ?> (<?= number_format(((int) $resume['file_size']) / 1024, 1) ?> KB).
                If your mobile browser does not render embedded PDFs inline, use the <strong>Open PDF in New Tab</strong> or <strong>Download Resume</strong> button above.
            </p>
        <?php else: ?>
            <div class="card">
                <h3>Resume PDF Pending Upload</h3>
                <p style="color: var(--text-secondary);">
                    No resume PDF has been uploaded yet. Please upload your exact resume PDF (or a redacted version) through the private Admin Dashboard under <strong>Resume Management</strong>.
                </p>
                <div class="btn-group" style="margin-top: 1rem;">
                    <a href="/contact" class="btn btn-primary">Request Resume via Contact</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
