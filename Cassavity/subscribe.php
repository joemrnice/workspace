<!-- 
================================================================================
=== SAVE AS subscribe.php (place in the same folder as the HTML file) ===
================================================================================
-->
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please provide a valid email address.'
        ]);
        exit;
    }

    // PRODUCTION: Here you would normally add to Mailchimp / database.
    // Demo simulates instant success.

    echo json_encode([
        'success' => true,
        'message' => 'You are now subscribed! Welcome to the Cassavity family.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>