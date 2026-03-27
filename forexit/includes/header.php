<?php
/**
 * Forexit – HTML Header / Nav partial
 * @var string $pageTitle – Set before including this file
 * @var bool   $requiresAuth – Set to true for protected pages
 */

$user = is_logged_in() ? current_user() : null;
$pageTitle = ($pageTitle ?? 'Trade Smarter') . ' — ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="Forexit – Trade big tech stocks with real-time market data.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/extra.css">
    <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<!-- ── Top Navigation ───────────────────────────────────────── -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="/" class="nav-brand">
            <span class="brand-icon">↗</span>
            <span class="brand-name">Forexit</span>
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="/" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Home</a></li>
            <?php if ($user): ?>
                <li><a href="/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="/trading.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'trading.php' ? 'active' : '' ?>">Trade</a></li>
                <li><a href="/billing.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'billing.php' ? 'active' : '' ?>">Billing</a></li>
            <?php endif; ?>
            <li><a href="/contact.php" class="nav-link">Contact</a></li>
        </ul>

        <div class="nav-actions">
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                <span class="theme-icon">☀</span>
            </button>
            <?php if ($user): ?>
                <div class="user-menu">
                    <button class="user-avatar-btn" id="userMenuBtn">
                        <span class="user-initials"><?= strtoupper(substr($user['fullname'], 0, 2)) ?></span>
                        <span class="user-name-short"><?= e(explode(' ', $user['fullname'])[0]) ?></span>
                        <span class="chevron">▾</span>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="dropdown-header">
                            <strong><?= e($user['fullname']) ?></strong>
                            <small><?= e($user['email']) ?></small>
                        </div>
                        <a href="/dashboard.php" class="dropdown-item">📊 Dashboard</a>
                        <a href="/trading.php"   class="dropdown-item">📈 Trade</a>
                        <a href="/profile.php"   class="dropdown-item">👤 Profile</a>
                        <a href="/billing.php"   class="dropdown-item">💳 Billing</a>
                        <hr class="dropdown-divider">
                        <a href="/logout.php"    class="dropdown-item text-danger">⬡ Sign Out</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login.php"    class="btn btn-ghost btn-sm">Sign In</a>
                <a href="/register.php" class="btn btn-primary btn-sm">Get Started</a>
            <?php endif; ?>
            <button class="nav-burger" id="navBurger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<!-- Flash messages -->
<?php $flashes = get_flash(); if (!empty($flashes)): ?>
<div class="flash-container">
    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="alert">
            <?= e($f['message']) ?>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Page content starts -->
<main class="page-main">
