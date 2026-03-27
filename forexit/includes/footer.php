<?php
/**
 * Forexit – HTML Footer partial
 */
?>
</main><!-- /page-main -->

<!-- ── Footer ────────────────────────────────────────────────── -->
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-brand">
            <a href="/" class="nav-brand">
                <span class="brand-icon">↗</span>
                <span class="brand-name">Forexit</span>
            </a>
            <p class="footer-tagline">Trade smarter. Invest with confidence.</p>
        </div>

        <div class="footer-links">
            <div class="footer-col">
                <h4>Platform</h4>
                <a href="/dashboard.php">Dashboard</a>
                <a href="/trading.php">Trade</a>
                <a href="/billing.php">Billing</a>
            </div>
            <div class="footer-col">
                <h4>Company</h4>
                <a href="/contact.php">Contact</a>
                <a href="#">About</a>
                <a href="#">Terms</a>
                <a href="#">Privacy</a>
            </div>
            <div class="footer-col">
                <h4>Markets</h4>
                <?php foreach (array_slice(get_tracked_symbols(), 0, 4) as $s): ?>
                    <a href="/trading.php?symbol=<?= e($s['symbol']) ?>"><?= e($s['symbol']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Newsletter -->
        <div class="footer-newsletter">
            <h4>Stay in the loop</h4>
            <form id="newsletterForm" class="newsletter-form" method="POST" action="/api/newsletter.php">
                <?= csrf_field() ?>
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn btn-primary btn-sm">Subscribe</button>
            </form>
            <p id="newsletterMsg" class="newsletter-msg"></p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. For demo purposes only. Not financial advice.</p>
        <p class="footer-powered">Powered by Finnhub · Stripe</p>
    </div>
</footer>

<!-- Global JS -->
<script src="/assets/js/main.js"></script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
