<?php
/**
 * Forexit – Landing Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

session_boot();
redirect_if_logged_in();

$symbols = get_tracked_symbols();
$pageTitle = 'Trade Smarter. Invest Confidently.';
$bodyClass = 'home-page';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Ticker ─────────────────────────────────────────────── -->
<div class="ticker-bar" style="margin-top:0;">
    <div class="ticker-track" id="tickerTrack">
        <?php foreach (array_merge($symbols, $symbols) as $s): ?>
        <div class="ticker-item">
            <span class="ticker-symbol"><?= e($s['symbol']) ?></span>
            <span class="ticker-price skeleton" style="width:60px;height:14px;display:inline-block;">...</span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ── Hero ──────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid-bg"></div>

    <div class="hero-content animate-in">
        <div class="hero-eyebrow">Real-time market data · Zero-commission trades</div>

        <h1 class="hero-title">
            Trade <span class="accent">Big Tech</span>
            <span class="line2">with confidence</span>
        </h1>

        <p class="hero-desc">
            Buy and sell shares of Apple, Microsoft, Google, Amazon and more —
            powered by live market data and a seamless trading dashboard.
        </p>

        <div class="hero-cta">
            <a href="/register.php" class="btn btn-primary btn-xl">Start Trading Free</a>
            <a href="#features"     class="btn btn-ghost   btn-xl">See How It Works</a>
        </div>

        <div class="hero-stats stagger">
            <div class="hero-stat">
                <span class="hero-stat-val" data-count="8">0</span>
                <span class="hero-stat-label">Assets</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-val" data-count="99.9">0</span>
                <span class="hero-stat-label">Uptime %</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-val" data-count="10000">0</span>
                <span class="hero-stat-label">Trades / day</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-val" data-count="0">$0</span>
                <span class="hero-stat-label">Commission</span>
            </div>
        </div>
    </div>
</section>

<!-- ── Live Market Prices ─────────────────────────────────── -->
<section class="section" style="background:var(--bg-1);">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Live Market</p>
            <h2 class="section-title">Real-time prices</h2>
            <p class="section-desc">Track your favourite tech stocks – prices update every 10 seconds.</p>
        </div>

        <div class="market-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;">
            <?php foreach ($symbols as $s): ?>
            <a href="/trading.php?symbol=<?= e($s['symbol']) ?>" class="card market-card" style="text-decoration:none;transition:all 0.2s;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                    <div>
                        <div style="font-family:var(--font-mono);font-weight:700;color:var(--text-0);font-size:1rem;"><?= e($s['symbol']) ?></div>
                        <div style="font-size:0.75rem;color:var(--text-3);"><?= e($s['name']) ?></div>
                    </div>
                    <span style="font-size:1.6rem;"><?= $s['logo'] ?></span>
                </div>
                <div style="font-family:var(--font-mono);font-size:1.4rem;font-weight:700;color:var(--text-0);" data-price-symbol="<?= e($s['symbol']) ?>">—</div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                    <span data-change-symbol="<?= e($s['symbol']) ?>" class="badge badge-neutral">—</span>
                    <span style="font-size:0.75rem;color:var(--text-3);">Trade →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Features ──────────────────────────────────────────── -->
<section class="section" id="features">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Features</p>
            <h2 class="section-title">Everything you need to trade</h2>
            <p class="section-desc">A professional-grade platform with a clean, intuitive interface.</p>
        </div>

        <div class="features-grid stagger">
            <?php
            $features = [
                ['icon'=>'📈','title'=>'Real-time Prices',   'desc'=>'Live price feeds from Finnhub API, updating every 60 seconds with intelligent caching.'],
                ['icon'=>'💰','title'=>'Instant Deposits',   'desc'=>'Deposit funds via Stripe – credit card, Apple Pay, Google Pay. Funds appear instantly.'],
                ['icon'=>'📊','title'=>'Portfolio Tracker',  'desc'=>'See your holdings, P&L, and portfolio value over time in an elegant dashboard.'],
                ['icon'=>'🔒','title'=>'Bank-level Security','desc'=>'CSRF protection, prepared statements, bcrypt passwords, HTTPS-only sessions.'],
                ['icon'=>'🤝','title'=>'Zero Commission',    'desc'=>'No hidden fees. Buy and sell at market price with no additional charges.'],
                ['icon'=>'📱','title'=>'Fully Responsive',   'desc'=>'A seamless experience across mobile, tablet, and desktop – trade anywhere.'],
            ];
            foreach ($features as $f): ?>
            <div class="feature-card" data-animate>
                <div class="feature-icon"><?= $f['icon'] ?></div>
                <h4 class="feature-title"><?= e($f['title']) ?></h4>
                <p><?= e($f['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── How it works ──────────────────────────────────────── -->
<section class="section" style="background:var(--bg-1);">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Get started</p>
            <h2 class="section-title">Trade in three steps</h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:32px;max-width:800px;margin:0 auto;">
            <?php
            $steps = [
                ['n'=>'01','title'=>'Create Account','desc'=>'Sign up in seconds with your email and a secure password.'],
                ['n'=>'02','title'=>'Deposit Funds', 'desc'=>'Add money to your trading account via Stripe – it\'s instant and secure.'],
                ['n'=>'03','title'=>'Start Trading', 'desc'=>'Pick a stock, enter a quantity, and place your order at the live market price.'],
            ];
            foreach ($steps as $st): ?>
            <div style="text-align:center;" data-animate>
                <div style="font-family:var(--font-mono);font-size:3rem;font-weight:700;color:var(--accent);opacity:0.3;margin-bottom:12px;"><?= $st['n'] ?></div>
                <h4 style="margin-bottom:8px;"><?= e($st['title']) ?></h4>
                <p style="font-size:0.875rem;"><?= e($st['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:48px;">
            <a href="/register.php" class="btn btn-primary btn-xl">Create Free Account</a>
        </div>
    </div>
</section>

<!-- ── CTA Banner ─────────────────────────────────────────── -->
<section class="section">
    <div class="container-md">
        <div style="background:linear-gradient(135deg,var(--bg-2),var(--bg-3));border:1px solid var(--border-bright);border-radius:var(--radius-xl);padding:64px 48px;text-align:center;" data-animate>
            <h2 style="margin-bottom:16px;">Ready to start trading?</h2>
            <p style="margin-bottom:32px;font-size:1.1rem;color:var(--text-2);">Join thousands of traders using Forexit to invest in big tech.</p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
                <a href="/register.php" class="btn btn-primary btn-xl">Get Started — It's Free</a>
                <a href="/contact.php"  class="btn btn-ghost   btn-xl">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
