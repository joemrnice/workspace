<?php
/**
 * Forexit – API: Get Market Prices
 * GET /api/prices.php               → All tracked symbols
 * GET /api/prices.php?symbol=AAPL   → Single symbol
 * GET /api/prices.php?symbol=AAPL&history=1 → With price history
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/market.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('X-Content-Type-Options: nosniff');

$market  = new MarketDataService();
$symbols = get_tracked_symbols();

$singleSymbol = filter_input(INPUT_GET, 'symbol', FILTER_SANITIZE_SPECIAL_CHARS);
$withHistory  = filter_input(INPUT_GET, 'history', FILTER_VALIDATE_INT) === 1;

if ($singleSymbol) {
    $singleSymbol = strtoupper($singleSymbol);
    $data = $market->getPrice($singleSymbol);

    if (!$data) {
        echo json_encode(['error' => 'Symbol not found']);
        exit;
    }

    if ($withHistory) {
        $data['history'] = $market->getPriceHistory($singleSymbol, 24);
    }

    echo json_encode($data);
    exit;
}

// All symbols
$symbolKeys = array_column($symbols, 'symbol');
$prices     = $market->getPrices($symbolKeys);

$result = [];
foreach ($symbols as $s) {
    $p = $prices[$s['symbol']] ?? null;
    $result[] = [
        'symbol'     => $s['symbol'],
        'name'       => $s['name'],
        'logo'       => $s['logo'],
        'price'      => $p ? $p['price']      : 0,
        'change'     => $p ? $p['change']     : 0,
        'change_pct' => $p ? $p['change_pct'] : 0,
        'high'       => $p ? $p['high']       : 0,
        'low'        => $p ? $p['low']        : 0,
    ];
}

echo json_encode(['prices' => $result, 'updated_at' => date('c')]);
