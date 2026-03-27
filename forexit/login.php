<?php
/**
 * Forexit – Login Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();
redirect_if_logged_in();

$error     = '';
$emailVal  = '';
$redirect  = filter_input(INPUT_GET, 'redirect', FILTER_SANITIZE_URL) ?? '/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $emailVal = $email;

    if (!validate_email($email) || empty($password)) {
        $error = 'Please enter a valid email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash, is_active FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if (!$user['is_active']) {
                $error = 'Your account has been deactivated. Please contact support.';
            } else {
                login_user((int)$user['id']);
                $redir = filter_var($redirect, FILTER_VALIDATE_URL) ? $redirect : '/dashboard.php';
                redirect($redir);
            }
        } else {
            $error = 'Incorrect email or password. Please try again.';
            // Timing-safe even on failure
            password_hash('dummy', PASSWORD_BCRYPT);
        }
    }
}

$pageTitle = 'Sign In';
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
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Sign in to your Forexit account.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= e($emailVal) ?>" placeholder="jane@example.com" required autofocus>
            </div>

            <div class="form-group">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <label class="form-label" for="password" style="margin-bottom:0;">Password</label>
                    <a href="#" style="font-size:0.75rem;color:var(--text-3);">Forgot password?</a>
                </div>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" id="remember" name="remember" style="width:auto;">
                <label for="remember" style="font-size:0.875rem;color:var(--text-2);cursor:pointer;">Keep me signed in</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">Sign In</button>
        </form>

        <p class="auth-footer">
            Don't have an account? <a href="/register.php">Create one free</a>
        </p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
