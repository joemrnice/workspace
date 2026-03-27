<?php
/**
 * Forexit – Registration Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();
redirect_if_logged_in();

$errors   = [];
$formData = ['fullname' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $fullname = trim($_POST['fullname'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validate
    if (strlen($fullname) < 2) $errors['fullname'] = 'Full name must be at least 2 characters.';
    if (!validate_email($email)) $errors['email'] = 'Please enter a valid email address.';
    if (!validate_password($password)) $errors['password'] = 'Password must be 8+ chars, include uppercase and a number.';
    if ($password !== $confirm) $errors['confirm_password'] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check email uniqueness
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'That email is already registered. <a href="/login.php">Sign in?</a>';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = db()->prepare(
            'INSERT INTO users (fullname, email, password_hash, balance) VALUES (?, ?, ?, 0.00)'
        );
        $stmt->execute([$fullname, $email, $hash]);
        $userId = (int) db()->lastInsertId();

        login_user($userId);
        flash('success', 'Welcome to Forexit! Deposit funds to start trading.');
        redirect('/dashboard.php');
    }

    $formData = ['fullname' => $fullname, 'email' => $email];
}

$pageTitle = 'Create Account';
$bodyClass = 'auth-body';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-page">
    <div class="auth-card animate-in">
        <div class="auth-brand">
            <a href="/" class="nav-brand" style="justify-content:center;">
                <span class="brand-icon">↗</span>
                <span class="brand-name">Forexit</span>
            </a>
            <h1 class="auth-title">Create your account</h1>
            <p class="auth-subtitle">Join Forexit and start trading today.</p>
        </div>

        <form method="POST" novalidate id="registerForm">
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label" for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" class="form-control <?= isset($errors['fullname']) ? 'is-invalid' : '' ?>"
                       value="<?= e($formData['fullname']) ?>" placeholder="Jane Doe" required autofocus>
                <?php if (isset($errors['fullname'])): ?>
                    <div class="form-error"><?= $errors['fullname'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       value="<?= e($formData['email']) ?>" placeholder="jane@example.com" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="form-error"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       placeholder="At least 8 chars, 1 uppercase, 1 number" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="form-error"><?= $errors['password'] ?></div>
                <?php endif; ?>
                <!-- Password strength -->
                <div id="pwStrengthBar" style="display:none;margin-top:6px;">
                    <div style="height:4px;background:var(--bg-3);border-radius:2px;overflow:hidden;">
                        <div id="pwStrengthFill" style="height:100%;width:0;border-radius:2px;transition:all 0.3s;"></div>
                    </div>
                    <div id="pwStrengthLabel" style="font-size:0.7rem;color:var(--text-3);margin-top:3px;"></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                       placeholder="Repeat your password" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="form-error"><?= $errors['confirm_password'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg mt-8">Create Account</button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="/login.php">Sign in</a>
        </p>
    </div>
</section>

<script>
// Password strength meter
const pwInput = document.getElementById('password');
const bar     = document.getElementById('pwStrengthBar');
const fill    = document.getElementById('pwStrengthFill');
const label   = document.getElementById('pwStrengthLabel');

pwInput?.addEventListener('input', () => {
    const val = pwInput.value;
    if (!val) { bar.style.display = 'none'; return; }
    bar.style.display = 'block';

    let score = 0;
    if (val.length >= 8)           score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;

    const levels = [
        { width: '25%', color: 'var(--red)',    text: 'Weak' },
        { width: '50%', color: 'var(--yellow)', text: 'Fair' },
        { width: '75%', color: 'var(--accent)',  text: 'Good' },
        { width: '100%',color: 'var(--green)',  text: 'Strong' },
    ];
    const lvl = levels[score - 1] || levels[0];
    fill.style.width       = lvl.width;
    fill.style.background  = lvl.color;
    label.textContent      = lvl.text;
    label.style.color      = lvl.color;
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
