<?php
/**
 * Forexit – Main Configuration
 * Copy this file to config.php and fill in your real values.
 * NEVER commit this file to version control.
 */

// ── Application ──────────────────────────────────────────────
define('APP_NAME',    'Forexit');
define('APP_URL',     'https://yourdomain.com');   // No trailing slash
define('APP_VERSION', '1.0.0');
define('TIMEZONE',    'UTC');

// ── Database ──────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_PORT',     '3306');
define('DB_NAME',     'forexit');
define('DB_USER',     'your_db_user');
define('DB_PASS',     'your_db_password');
define('DB_CHARSET',  'utf8mb4');

// ── Market Data API (Finnhub – free tier) ─────────────────────
// Get your free key at https://finnhub.io/register
define('MARKET_API_PROVIDER',  'finnhub');           // 'finnhub' | 'alphavantage' | 'twelvedata'
define('MARKET_API_KEY',       'YOUR_FINNHUB_API_KEY');
define('MARKET_CACHE_SECONDS', 60);                  // Cache prices for 60 s

// ── Stripe ────────────────────────────────────────────────────
// Get keys at https://dashboard.stripe.com/apikeys  (use test keys during dev)
define('STRIPE_PUBLIC_KEY',   'pk_test_XXXXXXXXXXXXXXXX');
define('STRIPE_SECRET_KEY',   'sk_test_XXXXXXXXXXXXXXXX');
define('STRIPE_WEBHOOK_SECRET','whsec_XXXXXXXXXXXXXXXX');  // From Stripe webhook dashboard
define('STRIPE_CURRENCY',     'usd');

// ── Email (PHP mail / SMTP) ───────────────────────────────────
define('MAIL_FROM',    'noreply@yourdomain.com');
define('MAIL_FROM_NAME', APP_NAME);
define('ADMIN_EMAIL',  'admin@yourdomain.com');

// ── Security ──────────────────────────────────────────────────
define('SESSION_NAME',      'forexit_session');
define('SESSION_LIFETIME',  7200);     // 2 hours
define('CSRF_TOKEN_LENGTH', 32);

// ── Assets ────────────────────────────────────────────────────
define('ASSETS_URL', APP_URL . '/assets');

// ── Tracked Assets (Big Tech) ─────────────────────────────────
define('TRACKED_SYMBOLS', json_encode([
    ['symbol' => 'AAPL',  'name' => 'Apple Inc.',        'logo' => '🍎'],
    ['symbol' => 'MSFT',  'name' => 'Microsoft Corp.',   'logo' => '🪟'],
    ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.',     'logo' => '🔍'],
    ['symbol' => 'AMZN',  'name' => 'Amazon.com Inc.',   'logo' => '📦'],
    ['symbol' => 'META',  'name' => 'Meta Platforms',    'logo' => '👥'],
    ['symbol' => 'NVDA',  'name' => 'NVIDIA Corp.',      'logo' => '🟢'],
    ['symbol' => 'TSLA',  'name' => 'Tesla Inc.',        'logo' => '⚡'],
    ['symbol' => 'NFLX',  'name' => 'Netflix Inc.',      'logo' => '🎬'],
]));

// Set timezone globally
date_default_timezone_set(TIMEZONE);
