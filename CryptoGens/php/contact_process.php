<?php
// php/contact_process.php
require_once 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('../contact.php', 'error', 'Invalid request method.');
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    redirectWithMessage('../contact.php', 'error', 'Invalid security token.');
}

// Get and sanitize inputs
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Server-side validation
$errors = [];
if (empty($name)) {
    $errors[] = "Name is required.";
}
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!isValidEmail($email)) {
    $errors[] = "Invalid email format.";
}
if (empty($message)) {
    $errors[] = "Message is required.";
} elseif (strlen($message) < 5) {
    $errors[] = "Message must be at least 5 characters.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => implode('<br>', $errors)];
    header("Location: ../contact.php");
    exit;
}

// Insert into database
try {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    redirectWithMessage('../contact.php', 'success', 'Thank you for contacting us! We will get back to you soon.');
} catch (PDOException $e) {
    error_log("Contact insert error: " . $e->getMessage());
    redirectWithMessage('../contact.php', 'error', 'Something went wrong. Please try again later.');
}
?>