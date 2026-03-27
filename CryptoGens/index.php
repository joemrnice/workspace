<!-- index.php -->
<?php include 'header.php'; ?>

<section class="hero">
    <div class="container hero-content">
        <h1>Welcome to <span class="gradient-text">Crypto Gens</span></h1>
        <p>Your gateway to the future of finance. Track prices, get insights, and join the revolution.</p>
        <a href="register.php" class="btn btn-primary btn-large">Get Started <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<section class="prices">
    <div class="container">
        <h2>Live Crypto Prices</h2>
        <div id="crypto-ticker" class="ticker-grid">
            <div class="loader">Loading prices...</div>
        </div>
        <div class="ticker-controls">
            <button id="refresh-prices" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Refresh</button>
            <span id="last-update" class="last-update"></span>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Why Choose Crypto Gens?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-chart-line"></i>
                <h3>Live Prices</h3>
                <p>Real-time cryptocurrency prices from top exchanges.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-user-shield"></i>
                <h3>Secure & Private</h3>
                <p>Your data is encrypted and never shared with third parties.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-newspaper"></i>
                <h3>Exclusive News</h3>
                <p>Subscribe to get the latest crypto updates directly.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Our team is here to help you anytime.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>