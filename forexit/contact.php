<?php
/**
 * Forexit – Contact Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();

$errors   = [];
$success  = false;
$formData = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name)    < 2)    $errors['name']    = 'Please enter your name.';
    if (!validate_email($email)) $errors['email']   = 'Please enter a valid email.';
    if (strlen($message) < 10)   $errors['message'] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        $stmt = db()->prepare(
            'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $subject, $message]);

        // Optional: send email notification
        $mailSubject = 'New Contact Form: ' . ($subject ?: 'General Inquiry');
        $mailBody    = "From: {$name} <{$email}>\n\n{$message}";
        @mail(ADMIN_EMAIL, $mailSubject, $mailBody, "From: " . MAIL_FROM);

        $success = true;
    }

    $formData = compact('name', 'email', 'subject', 'message');
}

$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:64px 24px 80px;">
    <div style="display:grid;grid-template-columns:1fr 480px;gap:64px;align-items:start;max-width:1000px;margin:0 auto;">

        <!-- Left: contact info -->
        <div>
            <p class="section-eyebrow">Get in touch</p>
            <h2 style="margin-bottom:20px;">We'd love to hear<br>from you</h2>
            <p style="font-size:1rem;color:var(--text-2);line-height:1.8;margin-bottom:40px;">
                Have a question about Forexit, a feature request, or just want to say hello?
                Fill out the form and we'll get back to you within 24 hours.
            </p>

            <div style="display:flex;flex-direction:column;gap:24px;">
                <?php
                $contacts = [
                    ['icon'=>'📧','label'=>'Email',  'val'=>'support@forexit.io'],
                    ['icon'=>'💬','label'=>'Chat',   'val'=>'Live chat (coming soon)'],
                    ['icon'=>'🐦','label'=>'Twitter','val'=>'@ForexitApp'],
                ];
                foreach ($contacts as $c): ?>
                <div style="display:flex;align-items:center;gap:14px;">
                    <div style="width:44px;height:44px;background:var(--accent-dim);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;"><?= $c['icon'] ?></div>
                    <div>
                        <div style="font-size:0.72rem;color:var(--text-3);font-family:var(--font-mono);text-transform:uppercase;letter-spacing:0.08em;"><?= $c['label'] ?></div>
                        <div style="color:var(--text-0);"><?= e($c['val']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right: form -->
        <div class="card">
            <?php if ($success): ?>
                <div style="text-align:center;padding:24px 0;">
                    <div style="font-size:3rem;margin-bottom:12px;">✅</div>
                    <h3 style="margin-bottom:8px;">Message sent!</h3>
                    <p style="color:var(--text-2);">Thanks for reaching out. We'll reply to <strong><?= e($formData['email']) ?></strong> within 24 hours.</p>
                    <a href="/" class="btn btn-ghost mt-24">Back to Home</a>
                </div>
            <?php else: ?>
                <h3 style="margin-bottom:24px;">Send a message</h3>

                <form method="POST" novalidate>
                    <?= csrf_field() ?>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($formData['name']) ?>" placeholder="Jane Doe" required>
                            <?php if (isset($errors['name'])): ?><div class="form-error"><?= e($errors['name']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($formData['email']) ?>" placeholder="jane@example.com" required>
                            <?php if (isset($errors['email'])): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Subject (optional)</label>
                            <input type="text" name="subject" class="form-control" value="<?= e($formData['subject']) ?>" placeholder="How can we help?">
                        </div>

                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                                      rows="5" placeholder="Describe your question or feedback..." required><?= e($formData['message']) ?></textarea>
                            <?php if (isset($errors['message'])): ?><div class="form-error"><?= e($errors['message']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg">Send Message</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .container > div { grid-template-columns: 1fr !important; }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
