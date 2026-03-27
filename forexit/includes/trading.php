<?php
/**
 * Forexit – Trading Service
 */

class TradingService {

    private PDO $db;
    private MarketDataService $market;

    public function __construct() {
        $this->db     = db();
        $this->market = new MarketDataService();
    }

    // ─────────────────────────────────────────
    // Buy an asset
    // ─────────────────────────────────────────
    public function buy(int $userId, string $symbol, float $quantity): array {
        $symbol = strtoupper($symbol);

        if ($quantity <= 0) {
            return ['success' => false, 'message' => 'Quantity must be greater than 0.'];
        }

        // Get current price
        $priceData = $this->market->getPrice($symbol);
        if (!$priceData) {
            return ['success' => false, 'message' => 'Unable to fetch price for ' . $symbol];
        }
        $price = (float)$priceData['price'];
        $total = $price * $quantity;

        $this->db->beginTransaction();
        try {
            // Check user balance
            $stmt = $this->db->prepare('SELECT balance FROM users WHERE id = ? FOR UPDATE');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user || (float)$user['balance'] < $total) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => sprintf('Insufficient balance. You need %s but have %s.',
                        '$' . number_format($total, 2),
                        '$' . number_format($user['balance'] ?? 0, 2)
                    )
                ];
            }

            // Deduct balance
            $stmt = $this->db->prepare('UPDATE users SET balance = balance - ? WHERE id = ?');
            $stmt->execute([$total, $userId]);

            // Update portfolio
            $this->upsertPortfolio($userId, $symbol, $quantity, $price, 'buy');

            // Record transaction
            $this->recordTransaction($userId, $symbol, 'buy', $quantity, $price, $total);

            $this->db->commit();

            return [
                'success'  => true,
                'message'  => sprintf('Successfully bought %.4f %s at %s.',
                    $quantity, $symbol, '$' . number_format($price, 2)),
                'total'    => $total,
                'price'    => $price,
                'quantity' => $quantity,
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('Buy error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Trade failed. Please try again.'];
        }
    }

    // ─────────────────────────────────────────
    // Sell an asset
    // ─────────────────────────────────────────
    public function sell(int $userId, string $symbol, float $quantity): array {
        $symbol = strtoupper($symbol);

        if ($quantity <= 0) {
            return ['success' => false, 'message' => 'Quantity must be greater than 0.'];
        }

        $priceData = $this->market->getPrice($symbol);
        if (!$priceData) {
            return ['success' => false, 'message' => 'Unable to fetch price for ' . $symbol];
        }
        $price = (float)$priceData['price'];
        $total = $price * $quantity;

        $this->db->beginTransaction();
        try {
            // Check portfolio holding
            $stmt = $this->db->prepare(
                'SELECT quantity, average_price FROM portfolio 
                 WHERE user_id = ? AND asset_symbol = ? FOR UPDATE'
            );
            $stmt->execute([$userId, $symbol]);
            $holding = $stmt->fetch();

            if (!$holding || (float)$holding['quantity'] < $quantity) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => sprintf('Insufficient holdings. You own %.4f %s.',
                        $holding ? (float)$holding['quantity'] : 0, $symbol)
                ];
            }

            // Update portfolio
            $this->upsertPortfolio($userId, $symbol, $quantity, $price, 'sell');

            // Credit balance
            $stmt = $this->db->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
            $stmt->execute([$total, $userId]);

            // Record transaction
            $this->recordTransaction($userId, $symbol, 'sell', $quantity, $price, $total);

            $this->db->commit();

            $profit = ($price - (float)$holding['average_price']) * $quantity;
            return [
                'success'  => true,
                'message'  => sprintf('Successfully sold %.4f %s at %s.',
                    $quantity, $symbol, '$' . number_format($price, 2)),
                'total'    => $total,
                'price'    => $price,
                'quantity' => $quantity,
                'profit'   => $profit,
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('Sell error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Trade failed. Please try again.'];
        }
    }

    // ─────────────────────────────────────────
    // Get user portfolio with current prices
    // ─────────────────────────────────────────
    public function getPortfolio(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM portfolio WHERE user_id = ? AND quantity > 0 ORDER BY asset_symbol'
        );
        $stmt->execute([$userId]);
        $holdings = $stmt->fetchAll();

        $portfolio  = [];
        $totalValue = 0;
        $totalCost  = 0;

        foreach ($holdings as $h) {
            $priceData   = $this->market->getPrice($h['asset_symbol']);
            $currentPrice = $priceData ? (float)$priceData['price'] : (float)$h['average_price'];
            $qty          = (float)$h['quantity'];
            $avgPrice     = (float)$h['average_price'];
            $value        = $currentPrice * $qty;
            $cost         = $avgPrice * $qty;
            $pnl          = $value - $cost;
            $pnlPct       = $cost > 0 ? ($pnl / $cost) * 100 : 0;

            $totalValue += $value;
            $totalCost  += $cost;

            $portfolio[] = [
                'symbol'        => $h['asset_symbol'],
                'name'          => get_symbol_name($h['asset_symbol']),
                'quantity'      => $qty,
                'average_price' => $avgPrice,
                'current_price' => $currentPrice,
                'value'         => $value,
                'cost'          => $cost,
                'pnl'           => $pnl,
                'pnl_pct'       => $pnlPct,
                'change'        => $priceData['change']     ?? 0,
                'change_pct'    => $priceData['change_pct'] ?? 0,
            ];
        }

        return [
            'holdings'    => $portfolio,
            'total_value' => $totalValue,
            'total_cost'  => $totalCost,
            'total_pnl'   => $totalValue - $totalCost,
            'total_pnl_pct' => $totalCost > 0 ? (($totalValue - $totalCost) / $totalCost) * 100 : 0,
        ];
    }

    // ─────────────────────────────────────────
    // Get recent transactions
    // ─────────────────────────────────────────
    public function getTransactions(int $userId, int $limit = 20): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT ?'
        );
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    // ─────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────
    private function upsertPortfolio(int $userId, string $symbol, float $quantity, float $price, string $action): void {
        if ($action === 'buy') {
            // Get existing holding to recalculate average price
            $stmt = $this->db->prepare(
                'SELECT quantity, average_price FROM portfolio WHERE user_id = ? AND asset_symbol = ?'
            );
            $stmt->execute([$userId, $symbol]);
            $existing = $stmt->fetch();

            if ($existing) {
                $existingQty   = (float)$existing['quantity'];
                $existingAvg   = (float)$existing['average_price'];
                $newTotalCost  = ($existingQty * $existingAvg) + ($quantity * $price);
                $newQty        = $existingQty + $quantity;
                $newAvgPrice   = $newQty > 0 ? $newTotalCost / $newQty : $price;

                $stmt = $this->db->prepare(
                    'UPDATE portfolio SET quantity = ?, average_price = ? WHERE user_id = ? AND asset_symbol = ?'
                );
                $stmt->execute([$newQty, $newAvgPrice, $userId, $symbol]);
            } else {
                $name = get_symbol_name($symbol);
                $stmt = $this->db->prepare(
                    'INSERT INTO portfolio (user_id, asset_symbol, asset_name, quantity, average_price)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([$userId, $symbol, $name, $quantity, $price]);
            }
        } else {
            // Sell: decrease quantity
            $stmt = $this->db->prepare(
                'UPDATE portfolio SET quantity = quantity - ? WHERE user_id = ? AND asset_symbol = ?'
            );
            $stmt->execute([$quantity, $userId, $symbol]);

            // Remove if quantity is ~0
            $stmt = $this->db->prepare(
                'DELETE FROM portfolio WHERE user_id = ? AND asset_symbol = ? AND quantity < 0.000001'
            );
            $stmt->execute([$userId, $symbol]);
        }
    }

    private function recordTransaction(int $userId, string $symbol, string $type, float $quantity, float $price, float $total): void {
        $name = get_symbol_name($symbol);
        $stmt = $this->db->prepare(
            'INSERT INTO transactions (user_id, asset_symbol, asset_name, transaction_type, quantity, price, total_amount)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $symbol, $name, $type, $quantity, $price, $total]);
    }
}
