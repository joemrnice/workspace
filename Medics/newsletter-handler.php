<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = trim($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address']);
    exit;
}

// Simulate subscription (in production you would add to Mailchimp / database)
$logEntry = date('Y-m-d H:i:s') . " | Newsletter subscription: $email\n";
file_put_contents('newsletter-log.txt', $logEntry, FILE_APPEND | LOCK_EX);

echo json_encode([
    'success' => true,
    'message' => 'Thank you for subscribing!'
]);
?>