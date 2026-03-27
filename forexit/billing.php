<?php
/**
 * Forexit – Billing & Payments Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();
require_login();

$userId = (int)$_SESSION['user_id'];
$user   = current_user();

// Get payment history
$stmt = db()->prepare(
    'SELECT * FROM payments WHERE user_id = ? ORDER BY created_at DESC LIMIT 20'
);
$stmt->execute([$userId]);
$payments = $stmt->fetchAll();

// Get all transactions (deposits + trades)
$stmt = db()->prepare(
    'SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 30'
);
$stmt->execute([$userId]);
$transactions = $stmt->fetchAll();

$pageTitle = 'Billing & Payments';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:40px 24px 80px;">
    <div style="max-width:860px;margin:0 auto;">

        <h2 style="margin-bottom:4px;">Billing & Payments</h2>
        <p class="text-muted mb-32">Manage your account balance and deposit history.</p>

        <!-- ── Balance card ─────────────────────────────────── -->
        <div class="card mb-24" style="background:linear-gradient(135deg,var(--bg-2),var(--bg-3));border-color:var(--border-bright);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:20px;">
                <div>
                    <div class="stat-label">Available Balance</div>
                    <div style="font-family:var(--font-mono);font-size:3rem;font-weight:700;color:var(--text-0);line-height:1;margin:12px 0;">
                        <?= format_currency($user['balance']) ?>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-3);">
                        Ready to trade · Withdrawals coming soon
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <button onclick="openDepositModal()" class="btn btn-primary btn-lg">
                        ＋ Add Funds
                    </button>
                    <a href="/trading.php" class="btn btn-ghost">Trade Now</a>
                </div>
            </div>
        </div>

        <!-- ── Deposit options ──────────────────────────────── -->
        <div class="card mb-24">
            <div class="card-header">
                <span class="card-title">Quick Deposit</span>
            </div>
            <p style="font-size:0.875rem;color:var(--text-2);margin-bottom:20px;">
                Choose an amount to add to your trading account. Powered by Stripe — all major cards accepted.
            </p>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px;margin-bottom:20px;">
                <?php foreach ([100, 250, 500, 1000, 2500, 5000] as $amount): ?>
                <button onclick="initStripeCheckout(<?= $amount ?>)"
                        class="btn btn-secondary"
                        style="flex-direction:column;gap:2px;padding:16px 8px;">
                    <span style="font-family:var(--font-mono);font-size:1.1rem;font-weight:700;">$<?= number_format($amount) ?></span>
                    <span style="font-size:0.7rem;color:var(--text-3);">USD</span>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Custom amount -->
            <div class="input-group">
                <span style="display:flex;align-items:center;padding:0 14px;background:var(--bg-1);border:1px solid var(--border-bright);border-right:none;border-radius:var(--radius) 0 0 var(--radius);color:var(--text-2);font-family:var(--font-mono);">$</span>
                <input type="number" id="customAmount" class="form-control" min="10" max="50000" step="1" placeholder="Custom amount (min $10)" style="border-radius:0;">
                <button onclick="initStripeCheckout(document.getElementById('customAmount').value)" class="btn btn-primary">Deposit</button>
            </div>

            <p style="font-size:0.75rem;color:var(--text-3);margin-top:12px;">
                🔒 Payments are processed securely by Stripe. Funds appear instantly. Test card: 4242 4242 4242 4242
            </p>
        </div>

        <!-- ── Success / Cancel messages ───────────────────── -->
        <?php
        $stripeStatus = filter_input(INPUT_GET, 'payment', FILTER_SANITIZE_SPECIAL_CHARS);
        if ($stripeStatus === 'success'):
        ?>
        <div class="alert alert-success mb-24">
            ✅ Your deposit was successful! Funds have been added to your balance.
        </div>
        <?php elseif ($stripeStatus === 'cancelled'): ?>
        <div class="alert alert-warning mb-24">
            ⚠️ Your deposit was cancelled. No charge was made.
        </div>
        <?php endif; ?>

        <!-- ── Deposit history ──────────────────────────────── -->
        <div class="card mb-24">
            <div class="card-header">
                <span class="card-title">Deposit History</span>
            </div>

            <?php if (empty($payments)): ?>
            <p style="color:var(--text-3);text-align:center;padding:24px 0;">No deposits yet.</p>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Date</th><th>Amount</th><th>Status</th><th>Reference</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $p): ?>
                        <tr>
                            <td style="color:var(--text-3);font-size:0.8rem;"><?= date('M j, Y H:i', strtotime($p['created_at'])) ?></td>
                            <td class="td-mono text-green">+<?= format_currency($p['amount']) ?></td>
                            <td>
                                <span class="badge <?= $p['status'] === 'completed' ? 'badge-up' : 'badge-neutral' ?>">
                                    <?= strtoupper($p['status']) ?>
                                </span>
                            </td>
                            <td style="font-size:0.72rem;color:var(--text-3);font-family:var(--font-mono);">
                                <?= e(substr($p['stripe_session_id'], 0, 20)) ?>...
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- ── Full transaction history ─────────────────────── -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">All Transactions</span>
            </div>

            <?php if (empty($transactions)): ?>
            <p style="color:var(--text-3);text-align:center;padding:24px 0;">No transactions yet.</p>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Date</th><th>Type</th><th>Asset</th><th>Qty</th><th>Price</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td style="font-size:0.78rem;color:var(--text-3);"><?= time_ago($tx['created_at']) ?></td>
                            <td>
                                <span class="badge <?= match($tx['transaction_type']) {
                                    'buy'     => 'badge-down',
                                    'sell'    => 'badge-up',
                                    'deposit' => 'badge-up',
                                    default   => 'badge-neutral',
                                } ?>">
                                    <?= strtoupper($tx['transaction_type']) ?>
                                </span>
                            </td>
                            <td class="td-mono"><?= e($tx['asset_symbol']) ?></td>
                            <td class="td-mono"><?= $tx['quantity'] ? number_format($tx['quantity'], 4) : '—' ?></td>
                            <td class="td-mono"><?= $tx['price'] ? format_currency($tx['price']) : '—' ?></td>
                            <td class="td-mono <?= in_array($tx['transaction_type'], ['sell','deposit']) ? 'text-green' : 'text-red' ?>">
                                <?= in_array($tx['transaction_type'], ['sell','deposit']) ? '+' : '-' ?><?= format_currency($tx['total_amount']) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Stripe JS ───────────────────────────────────────────── -->
<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe('<?= e(STRIPE_PUBLIC_KEY) ?>');

async function initStripeCheckout(amount) {
    amount = parseFloat(amount);
    if (isNaN(amount) || amount < 10) {
        alert('Minimum deposit is $10.');
        return;
    }
    amount = Math.floor(amount);

    const btn = event?.target;
    if (btn) { btn.disabled = true; btn.textContent = 'Redirecting...'; }

    try {
        const res  = await fetch('/api/stripe_checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                amount: amount,
                csrf_token: '<?= csrf_token() ?>'
            }),
        });
        const data = await res.json();

        if (data.url) {
            window.location.href = data.url;
        } else {
            alert(data.error || 'Payment setup failed. Please try again.');
        }
    } catch (e) {
        alert('Network error. Please try again.');
    } finally {
        if (btn) { btn.disabled = false; btn.textContent = '$' + amount; }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
