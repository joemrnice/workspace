<?php
// php/register_process.php
require_once 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('../register.php', 'error', 'Invalid request method.');
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    redirectWithMessage('../register.php', 'error', 'Invalid security token.');
}

// Get and sanitize inputs
$username = sanitize($_POST['username'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Server-side validation
$errors = [];

if (empty($username)) {
    $errors[] = "Username is required.";
} elseif (strlen($username) < 3) {
    $errors[] = "Username must be at least 3 characters.";
} elseif (usernameExists($pdo, $username)) {
    $errors[] = "Username already taken.";
}

if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!isValidEmail($email)) {
    $errors[] = "Invalid email format.";
} elseif (emailExists($pdo, $email)) {
    $errors[] = "Email already registered.";
}

if (empty($password)) {
    $errors[] = "Password is required.";
} elseif (!isStrongPassword($password)) {
    $errors[] = "Password must be at least 8 characters and contain at least one number.";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}

if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => implode('<br>', $errors)];
    header("Location: ../register.php");
    exit;
}

// Hash password and insert user
$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password_hash]);
    
    // Auto login after registration
    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['username'] = $username;
    
    redirectWithMessage('../dashboard.php', 'success', 'Registration successful! Welcome to Crypto Gens.');
} catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    redirectWithMessage('../register.php', 'error', 'Registration failed. Please try again later.');
}
?>