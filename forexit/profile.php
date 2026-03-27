<?php
/**
 * Forexit – Profile / Account Settings
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();
require_login();

$userId  = (int)$_SESSION['user_id'];
$user    = current_user();
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $action = $_POST['action'] ?? '';

    // ── Update profile ───────────────────────────────────────
    if ($action === 'update_profile') {
        $fullname = trim($_POST['fullname'] ?? '');
        $phone    = trim($_POST['phone']    ?? '');
        $country  = trim($_POST['country']  ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));

        if (strlen($fullname) < 2) $errors['fullname'] = 'Name must be at least 2 characters.';
        if (!validate_email($email)) $errors['email'] = 'Invalid email address.';

        if (empty($errors)) {
            // Check email uniqueness (excluding self)
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetch()) {
                $errors['email'] = 'That email is already taken.';
            }
        }

        if (empty($errors)) {
            $stmt = db()->prepare(
                'UPDATE users SET fullname = ?, email = ?, phone = ?, country = ? WHERE id = ?'
            );
            $stmt->execute([$fullname, $email, $phone, $country, $userId]);
            refresh_user_cache();
            $user    = current_user();
            $success = 'Profile updated successfully.';
        }
    }

    // ── Change password ──────────────────────────────────────
    elseif ($action === 'change_password') {
        $current    = $_POST['current_password']  ?? '';
        $newPw      = $_POST['new_password']       ?? '';
        $confirmPw  = $_POST['confirm_password']   ?? '';

        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();

        if (!password_verify($current, $row['password_hash'])) {
            $errors['current_password'] = 'Current password is incorrect.';
        } elseif (!validate_password($newPw)) {
            $errors['new_password'] = 'Password must be 8+ chars, include uppercase and a number.';
        } elseif ($newPw !== $confirmPw) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $hash = password_hash($newPw, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([$hash, $userId]);
            $success = 'Password changed successfully.';
        }
    }
}

$pageTitle = 'Profile Settings';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:40px 24px 80px;">
    <div style="max-width:640px;margin:0 auto;">
        <h2 style="margin-bottom:4px;">Account Settings</h2>
        <p class="text-muted mb-32">Manage your profile and password.</p>

        <?php if ($success): ?>
            <div class="alert alert-success mb-24"><?= e($success) ?></div>
        <?php endif; ?>

        <!-- Profile tabs -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="profile">Profile</button>
            <button class="tab-btn" data-tab="security">Security</button>
        </div>

        <!-- ── Profile tab ─────────────────────────────────── -->
        <div class="tab-panel active" data-panel="profile">
            <div class="card">
                <!-- Avatar placeholder -->
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:28px;padding-bottom:20px;border-bottom:1px solid var(--border);">
                    <div style="width:64px;height:64px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-mono);font-size:1.4rem;font-weight:700;color:#000;flex-shrink:0;">
                        <?= strtoupper(substr($user['fullname'], 0, 2)) ?>
                    </div>
                    <div>
                        <div style="font-weight:600;color:var(--text-0);"><?= e($user['fullname']) ?></div>
                        <div style="font-size:0.8rem;color:var(--text-3);">Member since <?= date('M Y', strtotime($user['created_at'])) ?></div>
                    </div>
                </div>

                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control <?= isset($errors['fullname']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user['fullname']) ?>" required>
                            <?php if (isset($errors['fullname'])): ?><div class="form-error"><?= e($errors['fullname']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group" style="grid-column:span 2;">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user['email']) ?>" required>
                            <?php if (isset($errors['email'])): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone (optional)</label>
                            <input type="tel" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Country (optional)</label>
                            <input type="text" name="country" class="form-control" value="<?= e($user['country'] ?? '') ?>" placeholder="e.g. United States">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-8">Save Changes</button>
                </form>
            </div>
        </div>

        <!-- ── Security tab ────────────────────────────────── -->
        <div class="tab-panel" data-panel="security">
            <div class="card">
                <h4 style="margin-bottom:20px;">Change Password</h4>

                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>" required>
                        <?php if (isset($errors['current_password'])): ?><div class="form-error"><?= e($errors['current_password']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" required>
                        <?php if (isset($errors['new_password'])): ?><div class="form-error"><?= e($errors['new_password']) ?></div><?php endif; ?>
                        <div class="form-hint">8+ chars, 1 uppercase, 1 number</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" required>
                        <?php if (isset($errors['confirm_password'])): ?><div class="form-error"><?= e($errors['confirm_password']) ?></div><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>

                <hr style="border:none;border-top:1px solid var(--border);margin:28px 0;">

                <!-- Danger zone -->
                <h4 style="color:var(--red);margin-bottom:12px;">Danger Zone</h4>
                <p style="font-size:0.875rem;color:var(--text-2);margin-bottom:16px;">
                    Once you delete your account, there is no going back. Please be certain.
                </p>
                <button class="btn btn-danger btn-sm" onclick="if(confirm('Are you sure? This cannot be undone.')) alert('Account deletion is disabled in demo mode.')">
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
