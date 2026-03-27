<?php
/**
 * Forexit – Stripe: Create Checkout Session
 * POST /api/stripe_checkout.php
 * Body: JSON { amount: 100, csrf_token: "..." }
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// ── Stripe PHP library ───────────────────────────────────────
// Install via: composer require stripe/stripe-php
// Or download from https://github.com/stripe/stripe-php/releases
$stripeLibPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($stripeLibPath)) {
    // Fallback: manual minimal Stripe API call
    json_response(['error' => 'Stripe library not installed. Run: composer require stripe/stripe-php'], 500);
}
require_once $stripeLibPath;

session_boot();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (!is_logged_in()) {
    json_response(['error' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

// Parse JSON body
$body      = file_get_contents('php://input');
$data      = json_decode($body, true);
$csrfToken = $data['csrf_token'] ?? '';

if (!verify_csrf($csrfToken)) {
    json_response(['error' => 'Invalid CSRF token'], 403);
}

$amount = filter_var($data['amount'] ?? 0, FILTER_VALIDATE_INT);
if (!$amount || $amount < 10 || $amount > 50000) {
    json_response(['error' => 'Amount must be between $10 and $50,000']);
}

$userId = (int)$_SESSION['user_id'];
$user   = current_user();

try {
    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency'     => STRIPE_CURRENCY,
                'product_data' => [
                    'name'        => 'Forexit Account Deposit',
                    'description' => 'Add funds to your Forexit trading account',
                ],
                'unit_amount'  => $amount * 100,  // Stripe expects cents
            ],
            'quantity' => 1,
        ]],
        'mode'              => 'payment',
        'success_url'       => APP_URL . '/api/stripe_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'        => APP_URL . '/billing.php?payment=cancelled',
        'client_reference_id' => (string)$userId,
        'customer_email'    => $user['email'],
        'metadata'          => [
            'user_id' => $userId,
            'amount'  => $amount,
        ],
    ]);

    // Record pending payment
    $stmt = db()->prepare(
        'INSERT INTO payments (user_id, stripe_session_id, amount, currency, status) VALUES (?, ?, ?, ?, "pending")'
    );
    $stmt->execute([$userId, $session->id, $amount, STRIPE_CURRENCY]);

    json_response(['url' => $session->url]);

} catch (\Stripe\Exception\ApiErrorException $e) {
    error_log('Stripe error: ' . $e->getMessage());
    json_response(['error' => 'Payment provider error: ' . $e->getMessage()], 500);
} catch (Exception $e) {
    error_log('Checkout error: ' . $e->getMessage());
    json_response(['error' => 'Internal server error.'], 500);
}
