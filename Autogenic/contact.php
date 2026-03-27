// contact.php
<?php
// Production-ready PHP contact handler for Autogenic
// Sanitizes inputs, validates, then shows clean success / error page

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

$name    = isset($_POST['name'])    ? sanitize_input($_POST['name']) : '';
$email   = isset($_POST['email'])   ? sanitize_input($_POST['email']) : '';
$subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
$message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

$errors = [];

if (empty($name)) {
    $errors[] = "Full name is required.";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}
if (empty($subject)) {
    $errors[] = "Subject is required.";
}
if (empty($message)) {
    $errors[] = "Message cannot be empty.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? 'Message Received' : 'Error'; ?> — Autogenic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Inter', system_ui, sans-serif; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#0A2540] text-white min-h-screen flex items-center justify-center p-6">
    <div class="max-w-2xl w-full">
        <?php if (empty($errors)): ?>
            <!-- SUCCESS -->
            <div class="bg-white/10 backdrop-blur-3xl rounded-3xl p-12 text-center">
                <div class="mx-auto w-20 h-20 flex items-center justify-center bg-[#00E5FF] text-[#0A2540] rounded-2xl text-5xl mb-8">✓</div>
                <h1 class="heading-font text-6xl font-semibold mb-6">Thank you, <?php echo $name; ?>!</h1>
                <p class="text-2xl text-white/80 mb-8">Your message has been received. Our team will reply within 24 hours.</p>
                
                <div class="bg-white/5 rounded-3xl p-6 mb-10 text-left text-sm">
                    <div class="flex justify-between py-3 border-b border-white/10">
                        <span class="text-white/60">Subject</span>
                        <span><?php echo $subject; ?></span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-white/10">
                        <span class="text-white/60">Email</span>
                        <span><?php echo $email; ?></span>
                    </div>
                </div>
                
                <a href="index.html" 
                   class="inline-flex items-center justify-center px-14 py-6 bg-[#00E5FF] hover:bg-white text-[#0A2540] font-semibold text-xl rounded-3xl">
                    ← BACK TO HOMEPAGE
                </a>
                
                <p class="text-white/40 text-xs mt-12">Autogenic • Engineered for the Future of Motion</p>
            </div>
        <?php else: ?>
            <!-- ERROR -->
            <div class="bg-white/10 backdrop-blur-3xl rounded-3xl p-12 text-center">
                <i class="fa-solid fa-triangle-exclamation text-7xl text-amber-400 mb-6"></i>
                <h1 class="heading-font text-5xl font-semibold mb-4">Something went wrong</h1>
                <ul class="text-left max-w-sm mx-auto mb-10 space-y-3">
                    <?php foreach ($errors as $error): ?>
                        <li class="flex items-start"><span class="text-red-400 mr-3">•</span> <?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="index.html" 
                   class="inline-flex items-center justify-center px-14 py-6 border border-white/30 hover:border-white text-white font-semibold text-xl rounded-3xl">
                    ← RETURN TO FORM
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>