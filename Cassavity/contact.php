<!-- 
================================================================================
=== SAVE AS contact.php (place in the same folder as the HTML file) ===
================================================================================
-->
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $company  = trim($_POST['company'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    $errors = [];

    if (empty($name)) {
        $errors[] = 'Full name is required.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if (empty($message)) {
        $errors[] = 'Message is required.';
    }

    if (count($errors) > 0) {
        echo json_encode([
            'success' => false,
            'message' => implode(' ', $errors)
        ]);
        exit;
    }

    // PRODUCTION: Here you would normally send an email or store in DB.
    // For this demo we simulate success instantly.
    // Example: mail("hello@cassavity.sl", "New Contact Form", $message, "From: $email");

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been received. We will reply within 24 hours.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>
