<?php
/**
 * Forexit – Simple Admin Dashboard
 * Protect this with HTTP Basic Auth or IP restriction in production.
 * 
 * Add to .htaccess for this directory:
 *   AuthType Basic
 *   AuthName "Admin"
 *   AuthUserFile /path/to/.htpasswd
 *   Require valid-user
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

session_boot();
require_login();

// In production add an admin role check
// For now just require being logged in

$db = db();

// Stats
$totalUsers    = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalRevenue  = $db->query('SELECT SUM(amount) FROM payments WHERE status="completed"')->fetchColumn() ?? 0;
$totalTrades   = $db->query('SELECT COUNT(*) FROM transactions WHERE transaction_type IN ("buy","sell")')->fetchColumn();
$pendingMsgs   = $db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read=0')->fetchColumn();
$subscribers   = $db->query('SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active=1')->fetchColumn();

// Recent users
$users         = $db->query('SELECT id,fullname,email,balance,created_at FROM users ORDER BY created_at DESC LIMIT 10')->fetchAll();

// Recent messages
$messages      = $db->query('SELECT * FROM contact_messages ORDER BY submitted_at DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin — Forexit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/extra.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-container">
        <a href="/" class="nav-brand"><span class="brand-icon">↗</span><span class="brand-name">Forexit Admin</span></a>
        <div class="nav-actions" style="margin-left:auto;">
            <a href="/dashboard.php" class="btn btn-ghost btn-sm">← App</a>
            <a href="/logout.php"    class="btn btn-secondary btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<main class="page-main">
<div class="container" style="padding:40px 24px 80px;">
    <h2 style="margin-bottom:4px;">Admin Overview</h2>
    <p class="text-muted mb-32"><?= date('F j, Y') ?></p>

    <!-- Stats -->
    <div class="dashboard-grid stagger" style="margin-bottom:32px;">
        <?php
        $adminStats = [
            ['label'=>'Total Users',     'value'=> $totalUsers,  'sub'=>'registered accounts'],
            ['label'=>'Revenue (USD)',    'value'=> '$'.number_format($totalRevenue,2), 'sub'=>'from deposits', 'raw'=>true],
            ['label'=>'Total Trades',    'value'=> $totalTrades, 'sub'=>'buy + sell orders'],
            ['label'=>'Unread Messages', 'value'=> $pendingMsgs, 'sub'=>'contact form'],
            ['label'=>'Subscribers',     'value'=> $subscribers, 'sub'=>'newsletter'],
        ];
        foreach ($adminStats as $s): ?>
        <div class="stat-card">
            <div class="stat-label"><?= e($s['label']) ?></div>
            <div class="stat-value"><?= ($s['raw'] ?? false) ? $s['value'] : number_format($s['value']) ?></div>
            <div class="stat-sub"><?= e($s['sub']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent users -->
    <div class="card mb-24">
        <div class="card-header">
            <span class="card-title">Recent Users</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Balance</th><th>Joined</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="td-mono"><?= $u['id'] ?></td>
                        <td><?= e($u['fullname']) ?></td>
                        <td style="color:var(--text-3);"><?= e($u['email']) ?></td>
                        <td class="td-mono text-green"><?= '$'.number_format($u['balance'],2) ?></td>
                        <td style="font-size:0.8rem;color:var(--text-3);"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Contact messages -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Contact Messages</span>
        </div>
        <?php if (empty($messages)): ?>
        <p style="color:var(--text-3);text-align:center;padding:24px 0;">No messages yet.</p>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>From</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><?= e($m['name']) ?></td>
                        <td style="color:var(--text-3);"><?= e($m['email']) ?></td>
                        <td><?= e($m['subject'] ?: '—') ?></td>
                        <td style="max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($m['message']) ?></td>
                        <td style="font-size:0.78rem;color:var(--text-3);"><?= date('M j', strtotime($m['submitted_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
</main>
<script src="/assets/js/main.js"></script>
</body>
</html>
