<?php
/**
 * Forexit – User Dashboard
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/market.php';
require_once __DIR__ . '/includes/trading.php';

session_boot();
require_login();

$user    = current_user();
$userId  = (int)$_SESSION['user_id'];
$trading = new TradingService();
$market  = new MarketDataService();

$portfolio    = $trading->getPortfolio($userId);
$transactions = $trading->getTransactions($userId, 10);
$symbols      = get_tracked_symbols();
$prices       = $market->getPrices(array_column($symbols, 'symbol'));

$pageTitle  = 'Dashboard';
$extraHead  = '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts/dist/apexcharts.min.css">';
$extraScripts = '
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="/assets/js/dashboard.js"></script>';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container dashboard-layout">

    <!-- ── Page header ─────────────────────────────────────── -->
    <div class="dashboard-header flex justify-between items-center flex-wrap gap-16">
        <div>
            <h2 style="margin-bottom:4px;">Good <?= date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') ?>, <?= e(explode(' ', $user['fullname'])[0]) ?> 👋</h2>
            <p class="text-muted" style="font-size:0.875rem;"><?= date('l, F j, Y') ?></p>
        </div>
        <div class="flex gap-8">
            <a href="/trading.php" class="btn btn-primary btn-sm">New Trade</a>
            <a href="/billing.php" class="btn btn-ghost btn-sm">Add Funds</a>
        </div>
    </div>

    <!-- ── Stat cards ──────────────────────────────────────── -->
    <div class="dashboard-grid stagger">
        <div class="stat-card">
            <div class="stat-label">Account Balance</div>
            <div class="stat-value" id="userBalance"><?= format_currency($user['balance']) ?></div>
            <div class="stat-sub"><a href="/billing.php" style="color:var(--accent);">+ Add funds</a></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Portfolio Value</div>
            <div class="stat-value"><?= format_currency($portfolio['total_value']) ?></div>
            <div class="stat-sub">
                <?php $pnl = $portfolio['total_pnl']; ?>
                <span class="<?= $pnl >= 0 ? 'text-green' : 'text-red' ?>">
                    <?= ($pnl >= 0 ? '+' : '') . format_currency(abs($pnl)) ?>
                    (<?= number_format($portfolio['total_pnl_pct'], 2) ?>%)
                </span>
                total P&amp;L
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Invested</div>
            <div class="stat-value"><?= format_currency($portfolio['total_cost']) ?></div>
            <div class="stat-sub"><?= count($portfolio['holdings']) ?> position<?= count($portfolio['holdings']) !== 1 ? 's' : '' ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Net Worth</div>
            <div class="stat-value"><?= format_currency($user['balance'] + $portfolio['total_value']) ?></div>
            <div class="stat-sub">Balance + Portfolio</div>
        </div>
    </div>

    <!-- ── Main grid ───────────────────────────────────────── -->
    <div class="main-content-grid">

        <!-- Left column -->
        <div>
            <!-- Portfolio chart -->
            <div class="card mb-24">
                <div class="card-header">
                    <span class="card-title">Portfolio Performance</span>
                    <span style="font-size:0.8rem;color:var(--text-3);">24h</span>
                </div>
                <div class="chart-container">
                    <canvas id="portfolioChart"></canvas>
                </div>
            </div>

            <!-- Holdings table -->
            <div class="card mb-24">
                <div class="card-header">
                    <span class="card-title">Holdings</span>
                    <a href="/trading.php" class="btn btn-ghost btn-sm">Trade</a>
                </div>

                <?php if (empty($portfolio['holdings'])): ?>
                <div style="text-align:center;padding:40px 0;color:var(--text-3);">
                    <div style="font-size:3rem;margin-bottom:12px;">📭</div>
                    <p>No holdings yet. <a href="/trading.php">Start trading</a> to build your portfolio.</p>
                </div>
                <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Asset</th>
                                <th>Quantity</th>
                                <th>Avg Price</th>
                                <th>Current</th>
                                <th>Value</th>
                                <th>P&L</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($portfolio['holdings'] as $h): ?>
                            <tr data-holding-symbol="<?= e($h['symbol']) ?>"
                                data-holding-qty="<?= e($h['quantity']) ?>"
                                data-holding-avg="<?= e($h['average_price']) ?>">
                                <td>
                                    <div class="asset-symbol"><?= e($h['symbol']) ?></div>
                                    <div style="font-size:0.72rem;color:var(--text-3);"><?= e($h['name']) ?></div>
                                </td>
                                <td class="td-mono"><?= number_format($h['quantity'], 4) ?></td>
                                <td class="td-mono"><?= format_currency($h['average_price']) ?></td>
                                <td class="td-mono" data-price-symbol="<?= e($h['symbol']) ?>"><?= format_currency($h['current_price']) ?></td>
                                <td class="td-mono" data-cell="value"><?= format_currency($h['value']) ?></td>
                                <td>
                                    <div class="td-mono <?= $h['pnl'] >= 0 ? 'text-green' : 'text-red' ?>" data-cell="pnl">
                                        <?= ($h['pnl'] >= 0 ? '+' : '') . format_currency(abs($h['pnl'])) ?>
                                    </div>
                                    <div style="font-size:0.72rem;" data-cell="pnlPct">
                                        <?= ($h['pnl_pct'] >= 0 ? '+' : '') . number_format($h['pnl_pct'], 2) ?>%
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <!-- Recent transactions -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Recent Transactions</span>
                </div>

                <?php if (empty($transactions)): ?>
                <p style="color:var(--text-3);text-align:center;padding:24px 0;">No transactions yet.</p>
                <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Date</th><th>Type</th><th>Asset</th><th>Qty</th><th>Price</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td style="font-size:0.78rem;color:var(--text-3);"><?= time_ago($tx['created_at']) ?></td>
                                <td>
                                    <span class="badge <?= $tx['transaction_type'] === 'buy' ? 'badge-up' : ($tx['transaction_type'] === 'sell' ? 'badge-down' : 'badge-neutral') ?>">
                                        <?= strtoupper($tx['transaction_type']) ?>
                                    </span>
                                </td>
                                <td class="td-mono"><?= e($tx['asset_symbol']) ?></td>
                                <td class="td-mono"><?= $tx['quantity'] ? number_format($tx['quantity'], 4) : '—' ?></td>
                                <td class="td-mono"><?= $tx['price'] ? format_currency($tx['price']) : '—' ?></td>
                                <td class="td-mono"><?= format_currency($tx['total_amount']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right sidebar -->
        <div>
            <!-- Quick Trade -->
            <div class="card mb-24">
                <div class="card-header">
                    <span class="card-title">Quick Trade</span>
                </div>

                <div class="trade-tabs">
                    <button class="trade-tab active-buy" data-type="buy">Buy</button>
                    <button class="trade-tab" data-type="sell">Sell</button>
                </div>

                <form id="tradeForm" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" id="tradeType" value="buy">

                    <div class="form-group">
                        <label class="form-label">Asset</label>
                        <select name="symbol" id="tradeSymbol" class="form-control">
                            <?php foreach ($symbols as $s): ?>
                                <option value="<?= e($s['symbol']) ?>"><?= e($s['symbol']) ?> — <?= e($s['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="price-display">
                        <span style="font-size:0.75rem;color:var(--text-3);font-family:var(--font-mono);">LIVE PRICE</span>
                        <span class="price-current" id="tradeLivePrice">—</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Quantity (shares)</label>
                        <input type="number" name="quantity" id="tradeQty" class="form-control"
                               min="0.0001" step="0.0001" placeholder="0.0000" required>
                    </div>

                    <div style="background:var(--bg-1);border-radius:var(--radius);padding:12px 16px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;font-family:var(--font-mono);font-size:0.875rem;">
                        <span style="color:var(--text-3);">ORDER TOTAL</span>
                        <span id="tradeTotal" style="color:var(--text-0);font-weight:700;">$0.00</span>
                    </div>

                    <div style="font-size:0.75rem;color:var(--text-3);margin-bottom:12px;">
                        Available: <span id="userBalanceSide" style="color:var(--text-1);font-family:var(--font-mono);"><?= format_currency($user['balance']) ?></span>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">Place Order</button>
                </form>
            </div>

            <!-- Market overview -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Market Overview</span>
                    <span style="font-size:0.7rem;color:var(--text-3);font-family:var(--font-mono);">AUTO-REFRESH</span>
                </div>

                <?php foreach ($symbols as $s):
                    $p = $prices[$s['symbol']] ?? null;
                    $price    = $p ? $p['price'] : 0;
                    $chgPct   = $p ? $p['change_pct'] : 0;
                    $isUp     = $chgPct >= 0;
                ?>
                <div class="asset-row" onclick="location.href='/trading.php?symbol=<?= e($s['symbol']) ?>'">
                    <div class="asset-icon"><?= $s['logo'] ?></div>
                    <div class="asset-info">
                        <div class="asset-symbol"><?= e($s['symbol']) ?></div>
                        <div class="asset-name"><?= e($s['name']) ?></div>
                    </div>
                    <div class="asset-price-info">
                        <div class="asset-price" data-price-symbol="<?= e($s['symbol']) ?>">
                            <?= $price ? format_currency($price) : '—' ?>
                        </div>
                        <span data-change-symbol="<?= e($s['symbol']) ?>" class="badge <?= $isUp ? 'badge-up' : 'badge-down' ?>">
                            <?= ($isUp ? '+' : '') . number_format($chgPct, 2) ?>%
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes priceFlashUp   { 0%,100%{background:transparent} 40%{background:rgba(0,224,150,0.15)} }
@keyframes priceFlashDown { 0%,100%{background:transparent} 40%{background:rgba(255,71,87,0.15)} }
.price-flash-up   { animation: priceFlashUp   0.6s ease; border-radius:4px; }
.price-flash-down { animation: priceFlashDown 0.6s ease; border-radius:4px; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
