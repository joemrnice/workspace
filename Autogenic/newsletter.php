// newsletter.php
<?php
// Production-ready PHP newsletter handler

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

$email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please provide a valid email address.";
} else {
    $error = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $error ? 'Error' : 'Subscribed'; ?> — Autogenic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Inter', system_ui, sans-serif; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#0A2540] text-white min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full">
        <?php if (!$error): ?>
            <div class="text-center bg-white/10 backdrop-blur-3xl rounded-3xl p-16">
                <i class="fa-solid fa-envelope-open text-7xl text-[#00E5FF] mb-8"></i>
                <h1 class="heading-font text-6xl font-semibold mb-6">You're in the circle.</h1>
                <p class="text-2xl">Thank you! You will receive the latest Autogenic news, previews, and early access invites.</p>
                <a href="index.html" class="mt-12 inline-block px-12 py-6 bg-[#00E5FF] text-[#0A2540] rounded-3xl font-semibold text-xl">BACK TO AUTOGENIC</a>
            </div>
        <?php else: ?>
            <div class="text-center bg-white/10 backdrop-blur-3xl rounded-3xl p-12">
                <i class="fa-solid fa-triangle-exclamation text-7xl text-amber-400 mb-6"></i>
                <h2 class="text-4xl font-semibold mb-8"><?php echo $error; ?></h2>
                <a href="index.html" class="inline-flex px-12 py-6 border border-white/40 text-white rounded-3xl">RETURN</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>