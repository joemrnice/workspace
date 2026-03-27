<?php
/**
 * Forexit – Authentication & Session Helpers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// ─────────────────────────────────────────────
// Session bootstrap
// ─────────────────────────────────────────────
function session_boot(): void {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure',   1);
        ini_set('session.use_strict_mode', 1);
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// ─────────────────────────────────────────────
// Check if user is logged in
// ─────────────────────────────────────────────
function is_logged_in(): bool {
    session_boot();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// ─────────────────────────────────────────────
// Require login – redirect if not
// ─────────────────────────────────────────────
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

// ─────────────────────────────────────────────
// Redirect if already logged in
// ─────────────────────────────────────────────
function redirect_if_logged_in(): void {
    if (is_logged_in()) {
        header('Location: /dashboard.php');
        exit;
    }
}

// ─────────────────────────────────────────────
// Get current user data (with cache in session)
// ─────────────────────────────────────────────
function current_user(): ?array {
    if (!is_logged_in()) return null;
    if (!isset($_SESSION['user_cache'])) {
        $stmt = db()->prepare('SELECT id, fullname, email, balance, avatar, phone, country, created_at FROM users WHERE id = ? AND is_active = 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        $_SESSION['user_cache'] = $user ?: null;
    }
    return $_SESSION['user_cache'];
}

// ─────────────────────────────────────────────
// Refresh user cache
// ─────────────────────────────────────────────
function refresh_user_cache(): void {
    unset($_SESSION['user_cache']);
}

// ─────────────────────────────────────────────
// Login: create session
// ─────────────────────────────────────────────
function login_user(int $userId): void {
    session_boot();
    session_regenerate_id(true);
    $_SESSION['user_id']   = $userId;
    $_SESSION['logged_at'] = time();
    unset($_SESSION['user_cache']);
}

// ─────────────────────────────────────────────
// Logout
// ─────────────────────────────────────────────
function logout_user(): void {
    session_boot();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}
