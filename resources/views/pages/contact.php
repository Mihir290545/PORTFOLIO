<?php
$success = \App\Core\Session::pullFlash('contact_success');
$error = \App\Core\Session::pullFlash('contact_error');
$errors = \App\Core\Session::pullFlash('contact_errors') ?? [];
$old = \App\Core\Session::pullFlash('contact_old') ?? [];

$whatsappUrl = 'https://wa.me/919586507812';
foreach ($socials as $s) {
    if (strtolower((string) $s['icon_key']) === 'whatsapp') {
        $whatsappUrl = $s['url'];
        break;
    }
}
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Contact</p>
            <h1>Get in Touch</h1>
            <p class="lead">Send a message using the form below or reach out directly via email, phone, or WhatsApp.</p>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3>Send a Message</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success" role="status"><?= $e($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert"><?= $e($error) ?></div>
                <?php endif; ?>

                <form id="contact-form" method="post" action="/contact" novalidate>
                    <?= \App\Services\CsrfService::field('contact') ?>
                    <input type="hidden" name="_csrf_form" value="contact">

                    <div class="form-group">
                        <label for="contact-name" class="form-label">Name</label>
                        <input type="text" id="contact-name" name="name" class="form-control" required maxlength="120" value="<?= $e($old['name'] ?? '') ?>">
                        <?php if (!empty($errors['name'])): ?>
                            <div class="field-error"><?= $e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="contact-email" class="form-label">Email</label>
                        <input type="email" id="contact-email" name="email" class="form-control" required maxlength="190" value="<?= $e($old['email'] ?? '') ?>">
                        <?php if (!empty($errors['email'])): ?>
                            <div class="field-error"><?= $e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="contact-subject" class="form-label">Subject</label>
                        <input type="text" id="contact-subject" name="subject" class="form-control" required maxlength="200" value="<?= $e($old['subject'] ?? '') ?>">
                        <?php if (!empty($errors['subject'])): ?>
                            <div class="field-error"><?= $e($errors['subject']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="contact-message" class="form-label">Message</label>
                        <textarea id="contact-message" name="message" class="form-control" required maxlength="5000"><?= $e($old['message'] ?? '') ?></textarea>
                        <?php if (!empty($errors['message'])): ?>
                            <div class="field-error"><?= $e($errors['message']) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <div class="card">
                <h3>Direct Contact</h3>
                <p style="color: var(--text-secondary);">Available for PHP Developer, Backend Developer, and Full Stack Developer opportunities.</p>

                <ul class="feature-list" style="list-style: none; padding-left: 0; margin-top: 1.5rem;">
                    <li style="margin-bottom: 1rem;">
                        <strong>Location:</strong><br>
                        <span style="color: var(--text-secondary);"><?= $e($profile['location']) ?></span>
                    </li>
                    <li style="margin-bottom: 1rem;">
                        <strong>Email:</strong><br>
                        <a href="mailto:<?= $e($profile['email']) ?>"><?= $e($profile['email']) ?></a>
                    </li>
                    <li style="margin-bottom: 1rem;">
                        <strong>Phone:</strong><br>
                        <a href="tel:<?= $e(preg_replace('/\s+/', '', (string) $profile['phone'])) ?>"><?= $e($profile['phone']) ?></a>
                    </li>
                    <li style="margin-bottom: 1rem;">
                        <strong>WhatsApp:</strong><br>
                        <a href="<?= $e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="margin-top: 0.35rem;">
                            Chat on WhatsApp
                        </a>
                    </li>
                </ul>

                <h4 style="margin-top: 1.5rem;">Profiles</h4>
                <div class="btn-group">
                    <?php foreach ($socials as $social): ?>
                        <?php if (strtolower((string) $social['icon_key']) !== 'whatsapp'): ?>
                            <a href="<?= $e($social['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                <?= $e($social['label']) ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
