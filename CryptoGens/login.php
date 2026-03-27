<!-- login.php -->
<?php include 'header.php'; ?>

<section class="form-section">
    <div class="container">
        <h2>Login to Your Account</h2>
        <?php $flash = getFlashMessage(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>
        <form action="php/login_process.php" method="POST" class="auth-form" id="login-form">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="form-group">
                <label for="login_credential">Username or Email</label>
                <input type="text" id="login_credential" name="login_credential" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
            <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>