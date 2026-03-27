<!-- dashboard.php -->
<?php
include 'header.php';
requireLogin();

// Fetch user info
$stmt = $pdo->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<section class="dashboard">
    <div class="container">
        <h2>Dashboard</h2>
        <div class="dashboard-card">
            <div class="user-info">
                <h3>Welcome, <?= htmlspecialchars($user['username']) ?>!</h3>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Member since:</strong> <?= date('F j, Y', strtotime($user['created_at'])) ?></p>
            </div>
            <div class="dashboard-actions">
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>