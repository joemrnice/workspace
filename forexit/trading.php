<?php
/**
 * Forexit – Full Trading Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/market.php';
require_once __DIR__ . '/includes/trading.php';

session_boot();
require_login();

$userId  = (int)$_SESSION['user_id'];
$user    = current_user();
$symbols = get_tracked_symbols();
$market  = new MarketDataService();
$trading = new TradingService();

$selectedSymbol = strtoupper(filter_input(INPUT_GET, 'symbol', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'AAPL');
$validSymbols   = array_column($symbols, 'symbol');
if (!in_array($selectedSymbol, $validSymbols)) $selectedSymbol = 'AAPL';

$priceData   = $market->getPrice($selectedSymbol);
$price       = $priceData ? (float)$priceData['price'] : 0;
$portfolio   = $trading->getPortfolio($userId);
$holding     = null;
foreach ($portfolio['holdings'] as $h) {
    if ($h['symbol'] === $selectedSymbol) { $holding = $h; break; }
}

$pageTitle    = $selectedSymbol . ' — Trade';
$extraScripts = '
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="/assets/js/trading.js"></script>';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top:32px;padding-bottom:64px;">

    <!-- Symbol selector row -->
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;overflow-x:auto;padding-bottom:4px;">
        <?php foreach ($symbols as $s): ?>
        <button class="btn btn-ghost btn-sm <?= $s['symbol'] === $selectedSymbol ? 'active-btn' : '' ?>"
                data-symbol-btn="<?= e($s['symbol']) ?>"
                style="<?= $s['symbol'] === $selectedSymbol ? 'border-color:var(--accent);color:var(--accent);' : '' ?>">
            <?= $s['logo'] ?> <?= e($s['symbol']) ?>
        </button>
        <?php endforeach; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">

        <!-- ── Left: Chart + Symbol Info ─────────────────────── -->
        <div>
            <!-- Symbol header -->
            <div class="card mb-24" style="padding:20px 24px;">
                <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                    <div>
                        <div style="font-family:var(--font-mono);font-size:1.2rem;font-weight:700;color:var(--text-0);" id="symbolName">
                            <?= e($selectedSymbol) ?> <span style="color:var(--text-3);font-size:0.8rem;"><?= e(get_symbol_name($selectedSymbol)) ?></span>
                        </div>
                    </div>
                    <div style="margin-left:auto;display:flex;align-items:baseline;gap:12px;flex-wrap:wrap;">
                        <span id="symbolCurrentPrice" style="font-family:var(--font-mono);font-size:2rem;font-weight:700;color:var(--text-0);">
                            <?= $price ? format_currency($price) : '—' ?>
                        </span>
                        <span id="symbolChange" class="<?= ($priceData['change'] ?? 0) >= 0 ? 'text-green' : 'text-red' ?> mono">
                            <?= ($priceData ? (($priceData['change'] >= 0 ? '+' : '') . number_format($priceData['change'], 2)) : '') ?>
                        </span>
                        <span id="symbolChangePct" class="badge <?= ($priceData['change_pct'] ?? 0) >= 0 ? 'badge-up' : 'badge-down' ?>">
                            <?= $priceData ? (($priceData['change_pct'] >= 0 ? '+' : '') . number_format($priceData['change_pct'], 2) . '%') : '—' ?>
                        </span>
                    </div>
                </div>

                <div style="display:flex;gap:32px;margin-top:16px;flex-wrap:wrap;">
                    <?php
                    $meta = [
                        'High'  => $priceData ? format_currency($priceData['high']) : '—',
                        'Low'   => $priceData ? format_currency($priceData['low'])  : '—',
                        'Open'  => $priceData ? format_currency($priceData['open'] ?? $price) : '—',
                    ];
                    foreach ($meta as $k => $v): ?>
                    <div>
                        <div style="font-size:0.7rem;color:var(--text-3);font-family:var(--font-mono);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:2px;"><?= $k ?></div>
                        <div id="symbol<?= $k ?>" style="font-family:var(--font-mono);color:var(--text-0);font-size:0.9rem;"><?= $v ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Chart -->
            <div class="card mb-24">
                <div class="card-header">
                    <span class="card-title">Price Chart — <?= e($selectedSymbol) ?></span>
                    <span style="font-size:0.7rem;color:var(--text-3);">LIVE</span>
                </div>
                <div class="chart-container" style="height:320px;">
                    <canvas id="symbolChart"></canvas>
                </div>
            </div>

            <!-- Portfolio position for this symbol -->
            <?php if ($holding): ?>
            <div class="card" style="border-color:<?= $holding['pnl'] >= 0 ? 'var(--green)' : 'var(--red)' ?>;">
                <div class="card-header">
                    <span class="card-title">Your Position — <?= e($selectedSymbol) ?></span>
                    <span class="badge <?= $holding['pnl'] >= 0 ? 'badge-up' : 'badge-down' ?>">
                        <?= ($holding['pnl'] >= 0 ? '+' : '') . format_currency($holding['pnl']) ?>
                    </span>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:16px;">
                    <?php
                    $posData = [
                        'Shares'     => number_format($holding['quantity'], 4),
                        'Avg Price'  => format_currency($holding['average_price']),
                        'Mkt Value'  => format_currency($holding['value']),
                        'Total Cost' => format_currency($holding['cost']),
                    ];
                    foreach ($posData as $k => $v): ?>
                    <div>
                        <div style="font-size:0.7rem;color:var(--text-3);font-family:var(--font-mono);text-transform:uppercase;margin-bottom:2px;"><?= $k ?></div>
                        <div style="font-family:var(--font-mono);color:var(--text-0);"><?= $v ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- ── Right: Order Panel ──────────────────────────────── -->
        <div style="position:sticky;top:calc(var(--nav-h) + 16px);">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Place Order</span>
                </div>

                <!-- Balance -->
                <div style="background:var(--bg-1);border-radius:var(--radius);padding:10px 14px;margin-bottom:16px;display:flex;justify-content:space-between;font-size:0.8rem;">
                    <span style="color:var(--text-3);font-family:var(--font-mono);">BALANCE</span>
                    <span id="userBalance" style="font-family:var(--font-mono);color:var(--text-0);font-weight:700;"><?= format_currency($user['balance']) ?></span>
                </div>

                <!-- Buy/Sell tabs -->
                <div class="trade-tabs">
                    <button class="trade-tab active-buy" data-type="buy">Buy</button>
                    <button class="trade-tab" data-type="sell">Sell</button>
                </div>

                <form id="tradeFormFull" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="type" id="tradeType" value="buy">
                    <input type="hidden" name="symbol" value="<?= e($selectedSymbol) ?>">

                    <!-- Live price -->
                    <div class="price-display" style="margin-bottom:16px;">
                        <span style="font-size:0.72rem;color:var(--text-3);font-family:var(--font-mono);">LIVE PRICE</span>
                        <span class="price-current" id="tradeLivePrice"><?= $price ? format_currency($price) : '—' ?></span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Number of Shares</label>
                        <input type="number" name="quantity" id="tradeQty" class="form-control"
                               min="0.0001" step="0.0001" placeholder="0.0000" required>
                        <div class="form-hint">
                            <?php if ($holding): ?>
                            Available to sell: <strong style="color:var(--text-1);"><?= number_format($holding['quantity'], 4) ?></strong> shares
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Quick quantity buttons -->
                    <?php if ($user['balance'] > 0 && $price > 0): ?>
                    <div style="display:flex;gap:4px;margin-bottom:16px;flex-wrap:wrap;">
                        <?php
                        $pcts = [25, 50, 75, 100];
                        foreach ($pcts as $pct):
                            $qty = round(($user['balance'] * ($pct/100)) / $price, 4);
                        ?>
                        <button type="button" class="btn btn-ghost btn-sm"
                                onclick="document.getElementById('tradeQty').value=<?= $qty ?>;document.getElementById('tradeQty').dispatchEvent(new Event('input'))">
                            <?= $pct ?>%
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Order summary -->
                    <div style="background:var(--bg-1);border-radius:var(--radius);padding:14px;margin-bottom:16px;">
                        <div style="display:flex;justify-content:space-between;font-size:0.8rem;margin-bottom:6px;">
                            <span style="color:var(--text-3);">Estimated Total</span>
                            <span id="tradeTotal" style="font-family:var(--font-mono);color:var(--text-0);font-weight:700;">$0.00</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:0.75rem;">
                            <span style="color:var(--text-3);">Commission</span>
                            <span style="color:var(--green);font-family:var(--font-mono);">FREE</span>
                        </div>
                    </div>

                    <button type="submit" id="tradeSubmitBtn" class="btn btn-success btn-block btn-lg">
                        Buy <?= e($selectedSymbol) ?>
                    </button>
                </form>

                <p style="font-size:0.72rem;color:var(--text-3);text-align:center;margin-top:12px;">
                    Trades execute at live market price. For demo only.
                </p>
            </div>
        </div>
    </div>

    <!-- All Holdings -->
    <?php if (!empty($portfolio['holdings'])): ?>
    <div class="card mt-32">
        <div class="card-header">
            <span class="card-title">All Holdings</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Symbol</th><th>Shares</th><th>Avg Price</th><th>Mkt Price</th><th>Value</th><th>P&L</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($portfolio['holdings'] as $h): ?>
                    <tr>
                        <td>
                            <div class="asset-symbol"><?= e($h['symbol']) ?></div>
                            <div style="font-size:0.72rem;color:var(--text-3);"><?= e($h['name']) ?></div>
                        </td>
                        <td class="td-mono"><?= number_format($h['quantity'], 4) ?></td>
                        <td class="td-mono"><?= format_currency($h['average_price']) ?></td>
                        <td class="td-mono" data-price-symbol="<?= e($h['symbol']) ?>"><?= format_currency($h['current_price']) ?></td>
                        <td class="td-mono"><?= format_currency($h['value']) ?></td>
                        <td>
                            <span class="<?= $h['pnl'] >= 0 ? 'text-green' : 'text-red' ?> mono">
                                <?= ($h['pnl'] >= 0 ? '+' : '') . format_currency(abs($h['pnl'])) ?>
                            </span>
                            <div style="font-size:0.72rem;color:var(--text-3);">
                                <?= ($h['pnl_pct'] >= 0 ? '+' : '') . number_format($h['pnl_pct'], 2) ?>%
                            </div>
                        </td>
                        <td>
                            <a href="/trading.php?symbol=<?= e($h['symbol']) ?>" class="btn btn-ghost btn-sm">Trade</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
