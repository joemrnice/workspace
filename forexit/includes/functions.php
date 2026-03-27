<?php
/**
 * Forexit – Utility Functions
 */

// ─────────────────────────────────────────────
// CSRF helpers
// ─────────────────────────────────────────────
function csrf_token(): string {
    session_boot();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf(string $token): bool {
    session_boot();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_check(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf($token)) {
        http_response_code(403);
        die('Invalid CSRF token. Please go back and try again.');
    }
}

// ─────────────────────────────────────────────
// Output escaping
// ─────────────────────────────────────────────
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// ─────────────────────────────────────────────
// Flash messages
// ─────────────────────────────────────────────
function flash(string $type, string $message): void {
    session_boot();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array {
    session_boot();
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function render_flash(): string {
    $html = '';
    foreach (get_flash() as $f) {
        $type = e($f['type']);   // success | error | warning | info
        $msg  = e($f['message']);
        $html .= "<div class=\"alert alert-{$type}\" role=\"alert\">{$msg}</div>";
    }
    return $html;
}

// ─────────────────────────────────────────────
// Validation helpers
// ─────────────────────────────────────────────
function validate_email(string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_password(string $password): bool {
    // At least 8 chars, 1 uppercase, 1 number
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[0-9]/', $password);
}

// ─────────────────────────────────────────────
// Redirect helper
// ─────────────────────────────────────────────
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ─────────────────────────────────────────────
// Format currency
// ─────────────────────────────────────────────
function format_currency(float $amount, string $currency = 'USD'): string {
    return '$' . number_format($amount, 2);
}

// ─────────────────────────────────────────────
// Format number
// ─────────────────────────────────────────────
function format_number(float $n, int $decimals = 2): string {
    return number_format($n, $decimals);
}

// ─────────────────────────────────────────────
// Percent badge
// ─────────────────────────────────────────────
function pct_badge(float $pct): string {
    $cls  = $pct >= 0 ? 'badge-up' : 'badge-down';
    $sign = $pct >= 0 ? '+' : '';
    return "<span class=\"badge {$cls}\">{$sign}" . number_format($pct, 2) . "%</span>";
}

// ─────────────────────────────────────────────
// Time ago
// ─────────────────────────────────────────────
function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)         return 'just now';
    if ($diff < 3600)       return floor($diff / 60) . 'm ago';
    if ($diff < 86400)      return floor($diff / 3600) . 'h ago';
    return date('M j, Y', strtotime($datetime));
}

// ─────────────────────────────────────────────
// JSON response helper (for API endpoints)
// ─────────────────────────────────────────────
function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ─────────────────────────────────────────────
// Get tracked symbols from config
// ─────────────────────────────────────────────
function get_tracked_symbols(): array {
    return json_decode(TRACKED_SYMBOLS, true);
}

function get_symbol_name(string $symbol): string {
    foreach (get_tracked_symbols() as $s) {
        if ($s['symbol'] === strtoupper($symbol)) return $s['name'];
    }
    return $symbol;
}
