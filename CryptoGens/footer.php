<!-- footer.php -->
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3><i class="fas fa-chart-line"></i> Crypto Gens</h3>
                    <p>Your trusted companion in the crypto world. Stay informed, stay ahead.</p>
                </div>
                <div class="footer-newsletter">
                    <h4>Subscribe to Newsletter</h4>
                    <form id="newsletter-form" class="newsletter-form">
                        <div class="form-group">
                            <input type="email" id="newsletter-email" placeholder="Enter your email" required>
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </div>
                        <div id="newsletter-message" class="message"></div>
                    </form>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <?php if (!isLoggedIn()): ?>
                            <li><a href="register.php">Register</a></li>
                            <li><a href="login.php">Login</a></li>
                        <?php else: ?>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Crypto Gens. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>