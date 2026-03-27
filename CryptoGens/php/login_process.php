<?php
// php/login_process.php
require_once 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('../login.php', 'error', 'Invalid request method.');
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    redirectWithMessage('../login.php', 'error', 'Invalid security token.');
}

$login_credential = sanitize($_POST['login_credential'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login_credential) || empty($password)) {
    redirectWithMessage('../login.php', 'error', 'Please fill in all fields.');
}

// Check if login credential is email or username
$is_email = isValidEmail($login_credential);
if ($is_email) {
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE email = ?");
} else {
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
}

$stmt->execute([$login_credential]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    // Login successful
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    redirectWithMessage('../dashboard.php', 'success', 'Welcome back, ' . $user['username'] . '!');
} else {
    redirectWithMessage('../login.php', 'error', 'Invalid credentials. Please try again.');
}
?>