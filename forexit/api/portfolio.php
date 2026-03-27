<?php
/**
 * Forexit – API: Portfolio History (for dashboard chart)
 * GET /api/portfolio.php?action=history
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

session_boot();
header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    json_response(['error' => 'Unauthorized'], 401);
}

$userId = (int)$_SESSION['user_id'];
$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

if ($action === 'history') {
    // Build a synthetic portfolio value history from price_history + current holdings
    $stmt = db()->prepare(
        'SELECT asset_symbol, quantity, average_price FROM portfolio WHERE user_id = ? AND quantity > 0'
    );
    $stmt->execute([$userId]);
    $holdings = $stmt->fetchAll();

    if (empty($holdings)) {
        // Return mock data so chart still renders
        $labels = [];
        $values = [];
        for ($i = 47; $i >= 0; $i--) {
            $labels[] = date('H:i', strtotime("-{$i}0 minutes"));
            $values[] = 0;
        }
        json_response(['labels' => $labels, 'values' => $values]);
    }

    // Get price history for each held symbol
    $histories = [];
    foreach ($holdings as $h) {
        $stmt = db()->prepare(
            'SELECT price, recorded_at FROM price_history
             WHERE asset_symbol = ? AND recorded_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
             ORDER BY recorded_at ASC LIMIT 100'
        );
        $stmt->execute([$h['asset_symbol']]);
        $rows = $stmt->fetchAll();
        if ($rows) {
            $histories[$h['asset_symbol']] = [
                'qty'  => (float)$h['quantity'],
                'rows' => $rows,
            ];
        }
    }

    // Build time-series
    if (empty($histories)) {
        // No price history yet – generate mock trend
        $stmt = db()->prepare('SELECT balance FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        $base = (float)($user['balance'] ?? 1000);

        $labels = [];
        $values = [];
        for ($i = 23; $i >= 0; $i--) {
            $labels[] = date('H:i', strtotime("-{$i} hour"));
            $noise    = (mt_rand(-200, 200) / 10000) * $base;
            $values[] = round(max(0, $base + $noise), 2);
        }
        json_response(['labels' => $labels, 'values' => $values]);
    }

    // Use the first symbol's timestamps as X axis
    $firstSymbol = array_key_first($histories);
    $rows        = $histories[$firstSymbol]['rows'];

    $labels = [];
    $values = [];

    foreach ($rows as $row) {
        $ts = strtotime($row['recorded_at']);
        $labels[] = date('H:i', $ts);

        $portfolioValue = 0;
        foreach ($histories as $sym => $data) {
            // Find closest price at this timestamp
            $closestPrice = null;
            $closestDiff  = PHP_INT_MAX;
            foreach ($data['rows'] as $r) {
                $diff = abs(strtotime($r['recorded_at']) - $ts);
                if ($diff < $closestDiff) {
                    $closestDiff  = $diff;
                    $closestPrice = (float)$r['price'];
                }
            }
            if ($closestPrice !== null) {
                $portfolioValue += $closestPrice * $data['qty'];
            }
        }
        $values[] = round($portfolioValue, 2);
    }

    json_response(['labels' => $labels, 'values' => $values]);
}

json_response(['error' => 'Unknown action']);
