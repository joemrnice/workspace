# Forexit — Trading Platform

A production-ready, full-stack trading platform for buying and selling shares of major tech companies (AAPL, MSFT, GOOGL, AMZN, META, NVDA, TSLA, NFLX) using real-time market data.

---

## ✨ Features

| Feature | Details |
|---|---|
| **Trading** | Buy & sell at live market price, portfolio tracking, P&L |
| **Real-time prices** | Finnhub API with 60-second intelligent caching |
| **Payments** | Stripe Checkout — card, Apple Pay, Google Pay |
| **Auth** | Registration, login, session management, CSRF protection |
| **Dashboard** | Portfolio chart, holdings, recent transactions |
| **Billing** | Deposit history, full transaction log |
| **Profile** | Update name/email, change password |
| **Contact** | Validated form, stored in DB, email notification |
| **Newsletter** | Email subscription with dedup |
| **Theme** | Dark / Light mode, persisted in localStorage |
| **Responsive** | Mobile, tablet, desktop |

---

## 📁 Directory Structure

```
forexit/
├── api/                    # JSON endpoints
│   ├── prices.php          # Market price fetcher (GET)
│   ├── trade.php           # Buy/sell executor (POST)
│   ├── portfolio.php       # Portfolio history (GET)
│   ├── newsletter.php      # Newsletter subscribe (POST)
│   ├── stripe_checkout.php # Create Stripe session (POST)
│   ├── stripe_success.php  # Handle Stripe redirect (GET)
│   └── stripe_webhook.php  # Stripe webhook (POST)
├── assets/
│   ├── css/style.css       # Main stylesheet
│   ├── js/
│   │   ├── main.js         # Global JS (nav, theme, ticker)
│   │   ├── dashboard.js    # Dashboard price updates + chart
│   │   └── trading.js      # Trading page chart + order panel
│   └── img/                # (Place logos/images here)
├── config/
│   ├── config.php          # ⚠️ Copy & fill in your keys
│   ├── database.php        # PDO singleton
│   └── .htaccess           # Deny web access to /config
├── database/
│   └── forexit.sql         # Full schema — import this first
├── includes/
│   ├── auth.php            # Session / login / logout helpers
│   ├── functions.php       # CSRF, flash, validation, utilities
│   ├── market.php          # MarketDataService (API + cache)
│   ├── trading.php         # TradingService (buy/sell/portfolio)
│   ├── header.php          # HTML <head> + nav
│   └── footer.php          # Footer + scripts
├── vendor/                 # Composer dependencies (Stripe SDK)
├── index.php               # Landing page
├── register.php            # User registration
├── login.php               # User login
├── logout.php              # Session destroy
├── dashboard.php           # User dashboard (protected)
├── trading.php             # Full trading page (protected)
├── billing.php             # Billing / deposits (protected)
├── profile.php             # Profile settings (protected)
├── contact.php             # Contact form (public)
├── .htaccess               # Security + URL rewriting
├── composer.json           # Stripe PHP dependency
└── README.md               # This file
```

---

## 🚀 Quick Setup

### 1. Requirements

- PHP 7.4+ (8.x recommended)
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` (or Nginx with equivalent config)
- Composer (for Stripe SDK)
- HTTPS in production (sessions use `secure` flag)

### 2. Clone / Download

```bash
git clone https://github.com/yourname/forexit.git
cd forexit
```

### 3. Install Composer Dependencies

```bash
composer install
```

This installs the Stripe PHP SDK. If you don't have Composer:
```bash
curl -sS https://getcomposer.org/installer | php
php composer.phar install
```

### 4. Create the Database

```bash
mysql -u root -p -e "CREATE DATABASE forexit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p forexit < database/forexit.sql
```

Or import via phpMyAdmin: **Import → Select `database/forexit.sql`**

### 5. Configure the Application

```bash
cp config/config.php config/config.php.bak   # backup example
nano config/config.php                         # edit values
```

Fill in these values:

```php
// Database
define('DB_HOST',  'localhost');
define('DB_NAME',  'forexit');
define('DB_USER',  'your_db_user');
define('DB_PASS',  'your_db_password');

// Market data (Finnhub — free tier)
define('MARKET_API_KEY', 'YOUR_FINNHUB_API_KEY');

// Stripe (use TEST keys during development)
define('STRIPE_PUBLIC_KEY',    'pk_test_...');
define('STRIPE_SECRET_KEY',    'sk_test_...');
define('STRIPE_WEBHOOK_SECRET','whsec_...');

// Your domain
define('APP_URL', 'https://yourdomain.com');
```

### 6. Set Up Web Server

**Apache (recommended):**
- Point DocumentRoot to the `forexit/` directory
- Ensure `AllowOverride All` is set (for `.htaccess`)
- Enable `mod_rewrite`: `a2enmod rewrite && service apache2 restart`

**Nginx:**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/forexit;
    index index.php;

    location / {
        try_files $uri $uri/ $uri.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /config/ { deny all; }
    location ~ /vendor/  { deny all; }
}
```

### 7. File Permissions

```bash
chmod 755 forexit/
chmod 644 forexit/**/*.php forexit/**/*.css forexit/**/*.js
```

---

## 🔑 API Keys

### Finnhub (Market Data — Free)

1. Go to [https://finnhub.io/register](https://finnhub.io/register)
2. Create a free account
3. Copy your API key from the dashboard
4. Paste it into `config/config.php` → `MARKET_API_KEY`

Free tier: 60 API calls/minute — more than enough with our 60-second cache.

**Alternative APIs:**
- **Alpha Vantage**: [https://www.alphavantage.co/support/#api-key](https://www.alphavantage.co/support/#api-key) — set `MARKET_API_PROVIDER` to `'alphavantage'`
- **Twelve Data**: [https://twelvedata.com/pricing](https://twelvedata.com/pricing) — set `MARKET_API_PROVIDER` to `'twelvedata'`

### Stripe (Payments)

1. Go to [https://dashboard.stripe.com/register](https://dashboard.stripe.com/register)
2. Create an account (no identity verification needed for test mode)
3. Go to **Developers → API Keys**
4. Copy `Publishable key` (pk_test_...) and `Secret key` (sk_test_...)
5. Paste them into `config/config.php`

**Test card numbers:**
| Card | Number | CVC | Expiry |
|------|--------|-----|--------|
| Visa (success) | 4242 4242 4242 4242 | Any 3 digits | Any future date |
| Declined | 4000 0000 0000 0002 | Any | Any |
| Requires auth | 4000 0025 0000 3155 | Any | Any |

**Webhook Setup (for production):**
1. Go to **Developers → Webhooks → Add endpoint**
2. URL: `https://yourdomain.com/api/stripe_webhook.php`
3. Events: `checkout.session.completed`, `payment_intent.payment_failed`
4. Copy the **Signing secret** (whsec_...) → `STRIPE_WEBHOOK_SECRET`

---

## 🧪 Testing the Application

### Registration & Login

1. Go to `/register.php`
2. Create an account with a valid email and strong password
3. You'll be redirected to `/dashboard.php`

### Depositing Funds

1. Go to `/billing.php`
2. Click any preset amount or enter a custom amount
3. You'll be redirected to Stripe's hosted checkout
4. Use test card: `4242 4242 4242 4242` | Any future expiry | Any CVC
5. After payment, you'll return to `/billing.php` with updated balance

### Trading

1. Go to `/trading.php`
2. Select a symbol (e.g., AAPL)
3. Enter a quantity
4. Click **Buy AAPL** (ensure you have sufficient balance)
5. Check `/dashboard.php` to see your updated portfolio

### Selling

1. On `/trading.php`, click the **Sell** tab
2. Enter a quantity ≤ your current holding
3. Click **Sell AAPL**
4. Balance increases, holding decreases

---

## 🔒 Security Checklist

- [x] CSRF tokens on all POST forms
- [x] Password hashing with bcrypt (cost 12)
- [x] Prepared statements / parameterized queries (no SQL injection)
- [x] XSS prevention via `htmlspecialchars()` on all output
- [x] Secure, HttpOnly, SameSite session cookies
- [x] `/config` directory blocked via `.htaccess`
- [x] Stripe webhook signature verification
- [x] Input validation and sanitization on all endpoints
- [x] Session regeneration on login

**For Production:**
- [ ] Enable HTTPS (Let's Encrypt is free)
- [ ] Uncomment HTTPS redirect in `.htaccess`
- [ ] Set `APP_URL` to your actual HTTPS domain
- [ ] Use Stripe live keys (not test keys)
- [ ] Enable Content Security Policy headers
- [ ] Set up error logging (don't display errors to users)

---

## 🔧 Customization

### Adding New Assets

In `config/config.php`, add to `TRACKED_SYMBOLS`:

```php
['symbol' => 'INTC', 'name' => 'Intel Corp.', 'logo' => '💙'],
```

### Changing Market Data API

Set `MARKET_API_PROVIDER` to:
- `'finnhub'` (default)
- `'alphavantage'`
- `'twelvedata'`

### Adjusting Cache Duration

Change `MARKET_CACHE_SECONDS` (default: 60 seconds).

---

## 📝 License

MIT License — use freely for personal and commercial projects.

---

## ⚠️ Disclaimer

Forexit is a **demonstration trading platform**. It uses real market data for price display, but all trades are simulated with virtual funds. It is **not a real brokerage** and should not be used for actual financial decisions.
