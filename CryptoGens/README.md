# README.md

## Crypto Gens - Cryptocurrency Website

A complete, production-ready cryptocurrency website with user registration, contact form, newsletter subscription, and live crypto price ticker.

### Features

- **Modern UI/UX**: Dark theme, glassmorphism, gradients, fully responsive
- **User System**: Registration, login, logout with password hashing
- **Contact Form**: Store messages in database with validation
- **Newsletter**: AJAX subscription with duplicate prevention
- **Live Crypto Prices**: CoinGecko API with fallback demo data
- **Security**: CSRF protection, prepared statements, XSS prevention

### Technology Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.4+ with PDO
- **Database**: MySQL
- **External**: FontAwesome, Google Fonts, CoinGecko API

### Installation

1. **Upload Files**  
   Upload all files to your web server's document root (e.g., `public_html` or `htdocs`).

2. **Database Setup**  
   - Create a MySQL database (e.g., `crypto_gens`).
   - Import the `database.sql` file into your database.
   - Update database credentials in `php/config.php`:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'crypto_gens');
     define('DB_USER', 'your_db_user');
     define('DB_PASS', 'your_db_password');

Permissions
Ensure the php/ directory is protected. The provided .htaccess file restricts direct access to PHP files. If using Apache, make sure mod_rewrite and .htaccess overrides are enabled.

Web Server Requirements

PHP 7.4 or higher

MySQL 5.7 or higher

PDO MySQL extension enabled

Configuration

No additional configuration needed. The website will use the CoinGecko API for live prices. If the API fails, demo data is shown.

Access
Navigate to your domain to view the website. Register a new account or use existing credentials.

File Structure
text
/
├── index.html              # Homepage
├── contact.html            # Contact form page
├── register.html           # Registration page
├── login.html              # Login page
├── dashboard.html          # User dashboard (protected)
├── logout.html             # Logout script
├── css/
│   └── style.css          # All styles
├── js/
│   └── main.js            # JavaScript (ticker, AJAX, validation)
├── php/
│   ├── config.php         # Database connection & session start
│   ├── functions.php      # Helper functions
│   ├── contact_process.php
│   ├── register_process.php
│   ├── login_process.php
│   ├── subscribe_process.php
│   └── .htaccess          # Security for php folder
├── database.sql           # SQL dump
└── README.md
Security Notes
Passwords are hashed using password_hash().

All database queries use prepared statements.

Forms include CSRF tokens.

Output is escaped with htmlspecialchars().

The php/ directory is protected from direct access.

Customization
Live Price API: Change the coins in js/main.js (fetch URL).

Styling: Modify css/style.css variables for colors, fonts, etc.

Newsletter: Adjust AJAX endpoint or add mail integration.

Troubleshooting
Database connection error: Verify credentials in config.php and ensure MySQL is running.

Price ticker not loading: Check browser console for errors. The ticker falls back to demo data if API fails.

Forms not submitting: Ensure CSRF tokens are present. Check PHP error logs.

License
This project is for educational purposes. Use at your own risk.

text

```plaintext
.htaccess (root directory - optional for security)
# Optional: Add to root .htaccess to deny access to sensitive folders
<FilesMatch "\.(sql|ini|log|sh|inc|bak)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Protect php directory
RedirectMatch 403 ^/php/(?!.*(contact_process|register_process|login_process|subscribe_process)\.php$).*\.php$