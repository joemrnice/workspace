<?php
/**
 * Forexit – Stripe: Payment Success Handler
 * GET /api/stripe_success.php?session_id=...
 * Called by Stripe after successful payment.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$stripeLibPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($stripeLibPath)) {
    header('Location: /billing.php?payment=error');
    exit;
}
require_once $stripeLibPath;

session_boot();
require_login();

$sessionId = filter_input(INPUT_GET, 'session_id', FILTER_SANITIZE_SPECIAL_CHARS);
$userId    = (int)$_SESSION['user_id'];

if (!$sessionId) {
    header('Location: /billing.php?payment=error');
    exit;
}

try {
    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
    $session = \Stripe\Checkout\Session::retrieve($sessionId);

    if ($session->payment_status !== 'paid') {
        header('Location: /billing.php?payment=cancelled');
        exit;
    }

    // Verify the session belongs to this user
    if ((int)$session->client_reference_id !== $userId) {
        header('Location: /billing.php?payment=error');
        exit;
    }

    // Check if already processed (idempotency)
    $stmt = db()->prepare(
        'SELECT id, status FROM payments WHERE stripe_session_id = ?'
    );
    $stmt->execute([$sessionId]);
    $payment = $stmt->fetch();

    if (!$payment) {
        // Payment not found – create it
        $amount = $session->amount_total / 100;
        $stmt = db()->prepare(
            'INSERT INTO payments (user_id, stripe_session_id, stripe_payment_id, amount, currency, status)
             VALUES (?, ?, ?, ?, ?, "completed")'
        );
        $stmt->execute([
            $userId,
            $sessionId,
            $session->payment_intent,
            $amount,
            $session->currency,
        ]);

        // Credit user balance
        $stmt = db()->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
        $stmt->execute([$amount, $userId]);

        // Record as deposit transaction
        $stmt = db()->prepare(
            'INSERT INTO transactions (user_id, asset_symbol, asset_name, transaction_type, total_amount, note)
             VALUES (?, "DEPOSIT", "Account Deposit", "deposit", ?, ?)'
        );
        $stmt->execute([$userId, $amount, 'Stripe payment ' . $sessionId]);

    } elseif ($payment['status'] === 'pending') {
        // Mark completed
        $amount = $session->amount_total / 100;
        $stmt = db()->prepare(
            'UPDATE payments SET status = "completed", stripe_payment_id = ? WHERE stripe_session_id = ?'
        );
        $stmt->execute([$session->payment_intent, $sessionId]);

        // Credit balance
        $stmt = db()->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
        $stmt->execute([$amount, $userId]);

        // Record transaction
        $stmt = db()->prepare(
            'INSERT INTO transactions (user_id, asset_symbol, asset_name, transaction_type, total_amount, note)
             VALUES (?, "DEPOSIT", "Account Deposit", "deposit", ?, ?)'
        );
        $stmt->execute([$userId, $amount, 'Stripe payment ' . $sessionId]);
    }
    // If status is already 'completed', do nothing (already credited)

    refresh_user_cache();
    header('Location: /billing.php?payment=success');
    exit;

} catch (Exception $e) {
    error_log('Stripe success handler error: ' . $e->getMessage());
    header('Location: /billing.php?payment=error');
    exit;
}
