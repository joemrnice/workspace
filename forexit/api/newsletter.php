<?php
/**
 * Forexit – API: Newsletter Subscription
 * POST /api/newsletter.php
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

session_boot();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf($token)) {
    json_response(['success' => false, 'message' => 'Invalid request.'], 403);
}

$email = strtolower(trim($_POST['email'] ?? ''));

if (!validate_email($email)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address.']);
}

// Insert or ignore if already subscribed
$stmt = db()->prepare(
    'INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)'
);
$stmt->execute([$email]);
$affected = $stmt->rowCount();

if ($affected > 0) {
    json_response(['success' => true, 'message' => '🎉 You\'re subscribed! Welcome to Forexit updates.']);
} else {
    json_response(['success' => true, 'message' => 'You\'re already subscribed. Thanks!']);
}
