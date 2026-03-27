<?php
/**
 * Forexit – Market Data Service
 * Supports Finnhub (default), Alpha Vantage, Twelve Data
 */

class MarketDataService {

    private PDO $db;

    public function __construct() {
        $this->db = db();
    }

    // ─────────────────────────────────────────
    // Get current price for a symbol
    // Returns cached if within MARKET_CACHE_SECONDS
    // ─────────────────────────────────────────
    public function getPrice(string $symbol): ?array {
        $symbol = strtoupper($symbol);

        // Check cache
        $cached = $this->getCached($symbol);
        if ($cached) return $cached;

        // Fetch fresh
        $data = $this->fetchFromAPI($symbol);
        if ($data) {
            $this->storeCache($symbol, $data);
            // Record price history
            $this->recordHistory($symbol, (float)$data['price']);
        }
        return $data;
    }

    // ─────────────────────────────────────────
    // Get prices for multiple symbols
    // ─────────────────────────────────────────
    public function getPrices(array $symbols): array {
        $result = [];
        foreach ($symbols as $sym) {
            $p = $this->getPrice($sym);
            $result[$sym] = $p;
        }
        return $result;
    }

    // ─────────────────────────────────────────
    // Fetch from external API
    // ─────────────────────────────────────────
    private function fetchFromAPI(string $symbol): ?array {
        switch (MARKET_API_PROVIDER) {
            case 'finnhub':       return $this->fetchFinnhub($symbol);
            case 'alphavantage':  return $this->fetchAlphaVantage($symbol);
            case 'twelvedata':    return $this->fetchTwelveData($symbol);
            default:              return $this->fetchFinnhub($symbol);
        }
    }

    // ─────────────────────────────────────────
    // Finnhub
    // ─────────────────────────────────────────
    private function fetchFinnhub(string $symbol): ?array {
        $url = 'https://finnhub.io/api/v1/quote?symbol=' . urlencode($symbol)
             . '&token=' . MARKET_API_KEY;

        $raw = $this->httpGet($url);
        if (!$raw) return null;
        $d = json_decode($raw, true);

        if (empty($d) || !isset($d['c']) || $d['c'] == 0) {
            return $this->getFallbackPrice($symbol);
        }

        return [
            'symbol'     => $symbol,
            'price'      => (float)$d['c'],
            'change'     => (float)($d['d'] ?? 0),
            'change_pct' => (float)($d['dp'] ?? 0),
            'high'       => (float)($d['h'] ?? 0),
            'low'        => (float)($d['l'] ?? 0),
            'open'       => (float)($d['o'] ?? 0),
            'prev_close' => (float)($d['pc'] ?? 0),
        ];
    }

    // ─────────────────────────────────────────
    // Alpha Vantage (Global Quote)
    // ─────────────────────────────────────────
    private function fetchAlphaVantage(string $symbol): ?array {
        $url = 'https://www.alphavantage.co/query?function=GLOBAL_QUOTE'
             . '&symbol=' . urlencode($symbol)
             . '&apikey=' . MARKET_API_KEY;

        $raw = $this->httpGet($url);
        if (!$raw) return null;
        $d = json_decode($raw, true);

        $q = $d['Global Quote'] ?? null;
        if (!$q || empty($q['05. price'])) return $this->getFallbackPrice($symbol);

        $price     = (float)$q['05. price'];
        $prev      = (float)$q['08. previous close'];
        $change    = (float)$q['09. change'];
        $changePct = $prev > 0 ? ($change / $prev) * 100 : 0;

        return [
            'symbol'     => $symbol,
            'price'      => $price,
            'change'     => $change,
            'change_pct' => $changePct,
            'high'       => (float)$q['03. high'],
            'low'        => (float)$q['04. low'],
            'open'       => (float)$q['02. open'],
            'prev_close' => $prev,
        ];
    }

    // ─────────────────────────────────────────
    // Twelve Data
    // ─────────────────────────────────────────
    private function fetchTwelveData(string $symbol): ?array {
        $url = 'https://api.twelvedata.com/price?symbol=' . urlencode($symbol)
             . '&apikey=' . MARKET_API_KEY;

        $raw = $this->httpGet($url);
        if (!$raw) return null;
        $d = json_decode($raw, true);

        if (empty($d['price'])) return $this->getFallbackPrice($symbol);
        $price = (float)$d['price'];

        return [
            'symbol'     => $symbol,
            'price'      => $price,
            'change'     => 0,
            'change_pct' => 0,
            'high'       => 0,
            'low'        => 0,
        ];
    }

    // ─────────────────────────────────────────
    // Fallback – return last cached price or mock
    // ─────────────────────────────────────────
    private function getFallbackPrice(string $symbol): ?array {
        $stmt = $this->db->prepare('SELECT * FROM market_data WHERE asset_symbol = ?');
        $stmt->execute([$symbol]);
        $row = $stmt->fetch();
        if ($row) {
            return [
                'symbol'     => $symbol,
                'price'      => (float)$row['price'],
                'change'     => (float)$row['change'],
                'change_pct' => (float)$row['change_pct'],
                'high'       => (float)$row['high'],
                'low'        => (float)$row['low'],
                'cached'     => true,
            ];
        }
        // Demo mock prices as last resort
        $mock = [
            'AAPL' => 189.50, 'MSFT' => 415.20, 'GOOGL' => 172.30,
            'AMZN' => 185.40, 'META' => 504.10, 'NVDA'  => 875.60,
            'TSLA' => 175.30, 'NFLX' => 625.80,
        ];
        $price = $mock[$symbol] ?? 100.00;
        return [
            'symbol' => $symbol, 'price' => $price, 'change' => 0,
            'change_pct' => 0, 'high' => $price * 1.01, 'low' => $price * 0.99,
            'mock' => true,
        ];
    }

    // ─────────────────────────────────────────
    // Cache helpers
    // ─────────────────────────────────────────
    private function getCached(string $symbol): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM market_data WHERE asset_symbol = ? 
             AND fetched_at > DATE_SUB(NOW(), INTERVAL ? SECOND)'
        );
        $stmt->execute([$symbol, MARKET_CACHE_SECONDS]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return [
            'symbol'     => $row['asset_symbol'],
            'price'      => (float)$row['price'],
            'change'     => (float)$row['change'],
            'change_pct' => (float)$row['change_pct'],
            'high'       => (float)$row['high'],
            'low'        => (float)$row['low'],
            'cached'     => true,
        ];
    }

    private function storeCache(string $symbol, array $data): void {
        $stmt = $this->db->prepare(
            'INSERT INTO market_data (asset_symbol, price, `change`, change_pct, high, low, fetched_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE
               price = VALUES(price), `change` = VALUES(`change`),
               change_pct = VALUES(change_pct), high = VALUES(high),
               low = VALUES(low), fetched_at = NOW()'
        );
        $stmt->execute([
            $symbol,
            $data['price'],
            $data['change']     ?? 0,
            $data['change_pct'] ?? 0,
            $data['high']       ?? 0,
            $data['low']        ?? 0,
        ]);
    }

    private function recordHistory(string $symbol, float $price): void {
        $stmt = $this->db->prepare(
            'INSERT INTO price_history (asset_symbol, price) VALUES (?, ?)'
        );
        $stmt->execute([$symbol, $price]);
    }

    // ─────────────────────────────────────────
    // Get price history for chart (last N hours)
    // ─────────────────────────────────────────
    public function getPriceHistory(string $symbol, int $hours = 24): array {
        $stmt = $this->db->prepare(
            'SELECT price, recorded_at FROM price_history
             WHERE asset_symbol = ? AND recorded_at > DATE_SUB(NOW(), INTERVAL ? HOUR)
             ORDER BY recorded_at ASC LIMIT 200'
        );
        $stmt->execute([$symbol, $hours]);
        return $stmt->fetchAll();
    }

    // ─────────────────────────────────────────
    // HTTP GET
    // ─────────────────────────────────────────
    private function httpGet(string $url): ?string {
        $ctx = stream_context_create([
            'http' => [
                'timeout'    => 8,
                'user_agent' => 'Forexit/1.0',
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);
        $result = @file_get_contents($url, false, $ctx);
        return $result !== false ? $result : null;
    }
}
