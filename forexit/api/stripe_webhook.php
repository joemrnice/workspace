<?php
/**
 * Forexit – Stripe Webhook Handler
 * POST /api/stripe_webhook.php
 * 
 * Register this URL in your Stripe Dashboard → Developers → Webhooks
 * Events to listen for: checkout.session.completed, payment_intent.payment_failed
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$stripeLibPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($stripeLibPath)) require_once $stripeLibPath;

// Read raw body before any processing
$payload   = file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

http_response_code(200);
header('Content-Type: application/json');

if (empty(STRIPE_WEBHOOK_SECRET) || STRIPE_WEBHOOK_SECRET === 'whsec_XXXXXXXXXXXXXXXX') {
    // Webhook secret not configured – skip verification (dev only)
    error_log('Stripe webhook: secret not configured, skipping verification');
    echo json_encode(['status' => 'ok']);
    exit;
}

try {
    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
    $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, STRIPE_WEBHOOK_SECRET);
} catch (\UnexpectedValueException $e) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid payload']);
    exit;
} catch (\Stripe\Exception\SignatureVerificationException $e) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

// Handle events
switch ($event->type) {
    case 'checkout.session.completed':
        $session = $event->data->object;
        handleCheckoutCompleted($session);
        break;

    case 'payment_intent.payment_failed':
        $intent  = $event->data->object;
        handlePaymentFailed($intent);
        break;

    default:
        // Ignore unhandled events
        break;
}

echo json_encode(['status' => 'ok']);

// ─────────────────────────────────────────────────────────────
function handleCheckoutCompleted($session): void {
    $db        = db();
    $sessionId = $session->id;
    $userId    = (int)$session->client_reference_id;
    $amount    = $session->amount_total / 100;

    if (!$userId || !$sessionId) return;

    // Idempotency check
    $stmt = $db->prepare('SELECT id, status FROM payments WHERE stripe_session_id = ?');
    $stmt->execute([$sessionId]);
    $payment = $stmt->fetch();

    if ($payment && $payment['status'] === 'completed') return;

    $db->beginTransaction();
    try {
        if ($payment) {
            $stmt = $db->prepare(
                'UPDATE payments SET status = "completed", stripe_payment_id = ? WHERE stripe_session_id = ?'
            );
            $stmt->execute([$session->payment_intent, $sessionId]);
        } else {
            $stmt = $db->prepare(
                'INSERT INTO payments (user_id, stripe_session_id, stripe_payment_id, amount, currency, status)
                 VALUES (?, ?, ?, ?, ?, "completed")'
            );
            $stmt->execute([$userId, $sessionId, $session->payment_intent, $amount, $session->currency ?? 'usd']);
        }

        // Credit balance
        $stmt = $db->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
        $stmt->execute([$amount, $userId]);

        // Transaction record
        $stmt = $db->prepare(
            'INSERT INTO transactions (user_id, asset_symbol, asset_name, transaction_type, total_amount, note)
             VALUES (?, "DEPOSIT", "Account Deposit", "deposit", ?, ?)'
        );
        $stmt->execute([$userId, $amount, 'Webhook: Stripe ' . $sessionId]);

        $db->commit();
        error_log("Payment credited: user #{$userId} +\${$amount}");
    } catch (Exception $e) {
        $db->rollBack();
        error_log('Webhook handling error: ' . $e->getMessage());
    }
}

function handlePaymentFailed($intent): void {
    $stmt = db()->prepare(
        'UPDATE payments SET status = "failed" WHERE stripe_payment_id = ?'
    );
    $stmt->execute([$intent->id]);
}
