// js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Navigation Toggle
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking a link
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
            hamburger.classList.remove('active');
        });
    });
    
    // Crypto Price Ticker
    const tickerContainer = document.getElementById('crypto-ticker');
    const refreshBtn = document.getElementById('refresh-prices');
    const lastUpdateSpan = document.getElementById('last-update');
    
    // Fallback demo data
    const demoData = {
        bitcoin: { usd: 43210, usd_24h_change: 2.5 },
        ethereum: { usd: 2250, usd_24h_change: -1.2 },
        cardano: { usd: 0.45, usd_24h_change: 0.8 },
        solana: { usd: 95, usd_24h_change: 5.3 }
    };
    
    const coinNames = {
        bitcoin: 'Bitcoin',
        ethereum: 'Ethereum',
        cardano: 'Cardano',
        solana: 'Solana'
    };
    
    async function fetchPrices() {
        if (!tickerContainer) return;
        
        tickerContainer.innerHTML = '<div class="loader">Loading prices...</div>';
        
        try {
            const response = await fetch('https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,cardano,solana&vs_currencies=usd&include_24hr_change=true');
            
            if (!response.ok) {
                throw new Error('API request failed');
            }
            
            const data = await response.json();
            displayPrices(data);
            updateLastUpdateTime();
        } catch (error) {
            console.error('Error fetching prices:', error);
            // Use fallback demo data
            displayPrices(demoData, true);
            updateLastUpdateTime(true);
        }
    }
    
    function displayPrices(data, isFallback = false) {
        let html = '';
        
        for (const [coinId, coinData] of Object.entries(data)) {
            if (coinData.usd !== undefined) {
                const price = coinData.usd;
                const change = coinData.usd_24h_change || 0;
                const changeClass = change >= 0 ? 'positive' : 'negative';
                const changeSymbol = change >= 0 ? '+' : '';
                
                html += `
                    <div class="ticker-card">
                        <h3>${coinNames[coinId] || coinId}</h3>
                        <div class="price">$${formatPrice(price)}</div>
                        <div class="change ${changeClass}">${changeSymbol}${change.toFixed(2)}%</div>
                    </div>
                `;
            }
        }
        
        if (isFallback) {
            html += '<div class="loader" style="grid-column:1/-1; color:var(--warning);">Using demo data (API unavailable)</div>';
        }
        
        tickerContainer.innerHTML = html;
    }
    
    function formatPrice(price) {
        if (price < 1) {
            return price.toFixed(4);
        }
        return price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    
    function updateLastUpdateTime(isFallback = false) {
        if (lastUpdateSpan) {
            const now = new Date();
            const timeStr = now.toLocaleTimeString();
            lastUpdateSpan.textContent = `Last update: ${timeStr} ${isFallback ? '(Demo mode)' : ''}`;
        }
    }
    
    // Initial fetch
    if (tickerContainer) {
        fetchPrices();
        
        // Refresh button handler
        if (refreshBtn) {
            refreshBtn.addEventListener('click', fetchPrices);
        }
        
        // Auto-refresh every 60 seconds
        setInterval(fetchPrices, 60000);
    }
    
    // Newsletter Subscription AJAX
    const newsletterForm = document.getElementById('newsletter-form');
    const newsletterMessage = document.getElementById('newsletter-message');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const emailInput = document.getElementById('newsletter-email');
            const email = emailInput.value.trim();
            
            // Clear previous message
            newsletterMessage.innerHTML = '';
            newsletterMessage.className = 'message';
            
            // Basic validation
            if (!email) {
                showNewsletterMessage('Please enter an email address.', 'error');
                return;
            }
            
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showNewsletterMessage('Please enter a valid email address.', 'error');
                return;
            }
            
            // Show loading
            const submitBtn = newsletterForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
            submitBtn.disabled = true;
            
            try {
                const formData = new FormData();
                formData.append('email', email);
                
                const response = await fetch('php/subscribe_process.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNewsletterMessage(result.message, 'success');
                    emailInput.value = '';
                } else {
                    showNewsletterMessage(result.message, 'error');
                }
            } catch (error) {
                console.error('Newsletter subscription error:', error);
                showNewsletterMessage('Network error. Please try again.', 'error');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }
    
    function showNewsletterMessage(message, type) {
        if (newsletterMessage) {
            newsletterMessage.innerHTML = message;
            newsletterMessage.className = `message ${type}`;
            setTimeout(() => {
                newsletterMessage.innerHTML = '';
                newsletterMessage.className = 'message';
            }, 5000);
        }
    }
    
    // Client-side form validation for register and contact forms (enhancement)
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (username.length < 3) {
                e.preventDefault();
                alert('Username must be at least 3 characters.');
                return;
            }
            
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
            
            const passwordRegex = /^(?=.*[0-9]).{8,}$/;
            if (!passwordRegex.test(password)) {
                e.preventDefault();
                alert('Password must be at least 8 characters and contain at least one number.');
                return;
            }
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match.');
                return;
            }
        });
    }
    
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();
            
            if (name === '') {
                e.preventDefault();
                alert('Please enter your name.');
                return;
            }
            
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
            
            if (message.length < 5) {
                e.preventDefault();
                alert('Message must be at least 5 characters.');
                return;
            }
        });
    }
    
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const credential = document.getElementById('login_credential').value.trim();
            const password = document.getElementById('password').value;
            
            if (credential === '' || password === '') {
                e.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    }
    
    // Smooth scroll for anchor links (if any)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});