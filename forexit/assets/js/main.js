/**
 * Forexit – Main JavaScript
 * Handles: nav, theme, burger, dropdown, newsletter, ticker, modals
 */

'use strict';

// ── Theme ──────────────────────────────────────────────────────
const ThemeManager = {
    STORAGE_KEY: 'forexit_theme',

    init() {
        const saved  = localStorage.getItem(this.STORAGE_KEY);
        const system = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
        this.apply(saved || system);

        const btn = document.getElementById('themeToggle');
        if (btn) {
            btn.addEventListener('click', () => {
                const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                this.apply(next);
                localStorage.setItem(this.STORAGE_KEY, next);
            });
        }
    },

    apply(theme) {
        document.documentElement.dataset.theme = theme;
        const icon = document.querySelector('.theme-icon');
        if (icon) icon.textContent = theme === 'dark' ? '☀' : '◑';
    },
};

// ── Navbar scroll effect ──────────────────────────────────────
function initNavbar() {
    const nav = document.getElementById('navbar');
    if (!nav) return;

    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// ── Mobile burger ─────────────────────────────────────────────
function initBurger() {
    const btn   = document.getElementById('navBurger');
    const links = document.getElementById('navLinks');
    if (!btn || !links) return;

    btn.addEventListener('click', () => links.classList.toggle('open'));
    document.addEventListener('click', (e) => {
        if (!btn.contains(e.target) && !links.contains(e.target)) {
            links.classList.remove('open');
        }
    });
}

// ── User dropdown ─────────────────────────────────────────────
function initUserMenu() {
    const btn      = document.getElementById('userMenuBtn');
    const dropdown = document.getElementById('userDropdown');
    if (!btn || !dropdown) return;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('open');
    });

    document.addEventListener('click', () => dropdown.classList.remove('open'));
}

// ── Flash messages auto-dismiss ───────────────────────────────
function initFlashMessages() {
    const container = document.querySelector('.flash-container');
    if (!container) return;

    const alerts = container.querySelectorAll('.alert');
    alerts.forEach((alert, i) => {
        setTimeout(() => alert.remove(), 5000 + i * 500);
    });
}

// ── Newsletter form ───────────────────────────────────────────
function initNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    const msg  = document.getElementById('newsletterMsg');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('[type=submit]');
        btn.classList.add('btn-loading');
        btn.disabled = true;

        try {
            const res  = await fetch('/api/newsletter.php', {
                method: 'POST',
                body:   new FormData(form),
            });
            const data = await res.json();

            if (msg) {
                msg.textContent = data.message;
                msg.style.color = data.success ? 'var(--green)' : 'var(--red)';
            }
            if (data.success) form.reset();
        } catch {
            if (msg) { msg.textContent = 'Something went wrong.'; msg.style.color = 'var(--red)'; }
        } finally {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
        }
    });
}

// ── Tab system ────────────────────────────────────────────────
function initTabs() {
    document.querySelectorAll('.tabs').forEach(tabGroup => {
        const btns   = tabGroup.querySelectorAll('.tab-btn');
        const panels = document.querySelectorAll('.tab-panel');

        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                btns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const target = btn.dataset.tab;
                panels.forEach(p => {
                    p.classList.toggle('active', p.dataset.panel === target);
                });
            });
        });

        // Activate first
        if (btns[0] && !tabGroup.querySelector('.tab-btn.active')) btns[0].click();
    });
}

// ── Animate on scroll (IntersectionObserver) ──────────────────
function initScrollAnimation() {
    if (!window.IntersectionObserver) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(el => {
            if (el.isIntersecting) {
                el.target.classList.add('animate-in');
                observer.unobserve(el.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));
}

// ── Number counter animation ──────────────────────────────────
function animateCounter(el, target, duration = 1500) {
    const start     = Date.now();
    const startVal  = 0;
    const isDecimal = target % 1 !== 0;

    const update = () => {
        const elapsed = Date.now() - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased    = 1 - Math.pow(1 - progress, 3);
        const current  = startVal + (target - startVal) * eased;

        el.textContent = isDecimal
            ? '$' + current.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
            : Math.floor(current).toLocaleString('en-US');

        if (progress < 1) requestAnimationFrame(update);
    };

    requestAnimationFrame(update);
}

function initCounters() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el  = entry.target;
                const val = parseFloat(el.dataset.count);
                animateCounter(el, val);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count]').forEach(el => observer.observe(el));
}

// ── Ticker ────────────────────────────────────────────────────
async function initTicker() {
    const track = document.querySelector('.ticker-track');
    if (!track) return;

    const updateTicker = async () => {
        try {
            const res  = await fetch('/api/prices.php');
            const data = await res.json();
            if (!data.prices) return;

            const items = data.prices.map(p => {
                const cls  = p.change_pct >= 0 ? 'ticker-up' : 'ticker-down';
                const sign = p.change_pct >= 0 ? '+' : '';
                return `<div class="ticker-item">
                    <span class="ticker-symbol">${p.symbol}</span>
                    <span class="ticker-price">$${parseFloat(p.price).toFixed(2)}</span>
                    <span class="ticker-change ${cls}">${sign}${parseFloat(p.change_pct).toFixed(2)}%</span>
                </div>`;
            }).join('');

            // Duplicate for seamless loop
            track.innerHTML = items + items;
        } catch (e) {
            console.warn('Ticker update failed', e);
        }
    };

    await updateTicker();
    setInterval(updateTicker, 10_000);
}

// ── Utility: format currency ──────────────────────────────────
window.formatCurrency = (n) =>
    '$' + parseFloat(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

window.formatPct = (n) => {
    const v    = parseFloat(n).toFixed(2);
    const sign = n >= 0 ? '+' : '';
    return sign + v + '%';
};

// ── Bootstrap ─────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    ThemeManager.init();
    initNavbar();
    initBurger();
    initUserMenu();
    initFlashMessages();
    initNewsletterForm();
    initTabs();
    initScrollAnimation();
    initCounters();
    initTicker();
});
