<?php
/**
 * Forexit – API: Execute Trade (Buy / Sell)
 * POST /api/trade.php
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/market.php';
require_once __DIR__ . '/../includes/trading.php';

session_boot();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Auth check
if (!is_logged_in()) {
    json_response(['success' => false, 'message' => 'Unauthorized. Please log in.'], 401);
}

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

// CSRF
$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf($token)) {
    json_response(['success' => false, 'message' => 'Invalid request token. Please refresh the page.'], 403);
}

$userId = (int)$_SESSION['user_id'];
$symbol = strtoupper(trim($_POST['symbol'] ?? ''));
$type   = strtolower(trim($_POST['type']   ?? ''));
$qty    = filter_var($_POST['quantity'] ?? 0, FILTER_VALIDATE_FLOAT);

// Validate inputs
$validSymbols = array_column(get_tracked_symbols(), 'symbol');
if (!in_array($symbol, $validSymbols)) {
    json_response(['success' => false, 'message' => 'Invalid asset symbol.']);
}

if (!in_array($type, ['buy', 'sell'])) {
    json_response(['success' => false, 'message' => 'Invalid order type. Must be "buy" or "sell".']);
}

if ($qty === false || $qty <= 0) {
    json_response(['success' => false, 'message' => 'Quantity must be a positive number.']);
}

if ($qty > 1_000_000) {
    json_response(['success' => false, 'message' => 'Quantity exceeds maximum allowed per order.']);
}

// Execute trade
$trading = new TradingService();
$result  = $type === 'buy'
    ? $trading->buy($userId, $symbol, $qty)
    : $trading->sell($userId, $symbol, $qty);

// Append new balance to response
if ($result['success']) {
    $stmt = db()->prepare('SELECT balance FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    $result['new_balance'] = $row ? (float)$row['balance'] : null;
    refresh_user_cache();
}

json_response($result);
