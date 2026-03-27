/**
 * Forexit – Dashboard JavaScript
 * Handles: real-time price updates, portfolio chart, P&L
 */

'use strict';

const Dashboard = {
    priceInterval: null,
    chart: null,
    chartInterval: null,

    init() {
        this.bindEvents();
        this.startPriceUpdates();
        this.initPortfolioChart();
    },

    bindEvents() {
        // Portfolio tab switching
        document.querySelectorAll('[data-portfolio-tab]').forEach(btn => {
            btn.addEventListener('click', () => this.switchPortfolioTab(btn.dataset.portfolioTab));
        });
    },

    // ── Real-time price updates ──────────────────────────────
    async startPriceUpdates() {
        await this.updatePrices();
        this.priceInterval = setInterval(() => this.updatePrices(), 8_000);
    },

    async updatePrices() {
        try {
            const res  = await fetch('/api/prices.php');
            const data = await res.json();
            if (!data.prices) return;

            data.prices.forEach(p => {
                this.updatePriceElement(p.symbol, p);
            });

            this.updatePortfolioValues(data.prices);
        } catch (e) {
            console.warn('Price update failed', e);
        }
    },

    updatePriceElement(symbol, data) {
        const price    = parseFloat(data.price).toFixed(2);
        const chgPct   = parseFloat(data.change_pct).toFixed(2);
        const isUp     = data.change_pct >= 0;

        // Update price cells tagged with data-price-symbol
        document.querySelectorAll(`[data-price-symbol="${symbol}"]`).forEach(el => {
            const prev = parseFloat(el.textContent.replace(/[^0-9.]/g, ''));
            el.textContent = '$' + price;
            if (prev !== parseFloat(price)) {
                el.classList.add(isUp ? 'price-flash-up' : 'price-flash-down');
                setTimeout(() => el.classList.remove('price-flash-up', 'price-flash-down'), 600);
            }
        });

        // Update change badges
        document.querySelectorAll(`[data-change-symbol="${symbol}"]`).forEach(el => {
            const sign = isUp ? '+' : '';
            el.textContent = sign + chgPct + '%';
            el.className   = 'badge ' + (isUp ? 'badge-up' : 'badge-down');
        });
    },

    updatePortfolioValues(prices) {
        const priceMap = {};
        prices.forEach(p => priceMap[p.symbol] = parseFloat(p.price));

        // Update individual holding rows
        document.querySelectorAll('[data-holding-symbol]').forEach(row => {
            const symbol = row.dataset.holdingSymbol;
            const qty    = parseFloat(row.dataset.holdingQty || 0);
            const avg    = parseFloat(row.dataset.holdingAvg || 0);

            if (!priceMap[symbol]) return;

            const currentPrice = priceMap[symbol];
            const value        = currentPrice * qty;
            const cost         = avg * qty;
            const pnl          = value - cost;
            const pnlPct       = cost > 0 ? (pnl / cost) * 100 : 0;

            const valEl    = row.querySelector('[data-cell=value]');
            const pnlEl    = row.querySelector('[data-cell=pnl]');
            const pnlPctEl = row.querySelector('[data-cell=pnlPct]');

            if (valEl)    valEl.textContent    = '$' + value.toFixed(2);
            if (pnlEl)    pnlEl.textContent    = (pnl >= 0 ? '+' : '') + '$' + pnl.toFixed(2);
            if (pnlEl)    pnlEl.className       = pnl >= 0 ? 'text-green mono' : 'text-red mono';
            if (pnlPctEl) pnlPctEl.textContent = (pnlPct >= 0 ? '+' : '') + pnlPct.toFixed(2) + '%';
        });
    },

    // ── Portfolio chart ──────────────────────────────────────
    async initPortfolioChart() {
        const canvas = document.getElementById('portfolioChart');
        if (!canvas || !window.Chart) return;

        try {
            const res  = await fetch('/api/portfolio.php?action=history');
            const data = await res.json();

            if (!data.labels) return;

            this.chart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels:   data.labels,
                    datasets: [{
                        label:           'Portfolio Value',
                        data:            data.values,
                        borderColor:     getComputedStyle(document.documentElement)
                                            .getPropertyValue('--accent').trim() || '#00e5ff',
                        backgroundColor: 'rgba(0,229,255,0.05)',
                        borderWidth:     2,
                        pointRadius:     0,
                        pointHoverRadius:4,
                        fill:            true,
                        tension:         0.4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => '$' + parseFloat(ctx.raw).toFixed(2),
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid:    { color: 'rgba(255,255,255,0.04)' },
                            ticks:   { color: '#4d5a73', font: { family: 'Space Mono', size: 10 } },
                        },
                        y: {
                            grid:    { color: 'rgba(255,255,255,0.04)' },
                            ticks:   {
                                color: '#4d5a73',
                                font:  { family: 'Space Mono', size: 10 },
                                callback: (v) => '$' + v.toLocaleString(),
                            },
                        },
                    },
                },
            });
        } catch (e) {
            console.warn('Chart init failed', e);
        }
    },

    destroy() {
        if (this.priceInterval) clearInterval(this.priceInterval);
        if (this.chartInterval) clearInterval(this.chartInterval);
        if (this.chart) this.chart.destroy();
    },
};

// ── Trading panel (on dashboard) ──────────────────────────────
const TradingPanel = {
    currentSymbol: 'AAPL',
    currentPrice:  0,
    priceInterval: null,

    init() {
        const symbolSelect = document.getElementById('tradeSymbol');
        const qtyInput     = document.getElementById('tradeQty');
        const totalEl      = document.getElementById('tradeTotal');
        const tradeForm    = document.getElementById('tradeForm');
        const tabBtns      = document.querySelectorAll('.trade-tab');

        if (symbolSelect) {
            symbolSelect.addEventListener('change', () => {
                this.currentSymbol = symbolSelect.value;
                this.fetchPrice();
            });
        }

        if (qtyInput) {
            qtyInput.addEventListener('input', () => this.updateTotal());
        }

        if (tabBtns) {
            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach(b => b.className = 'trade-tab');
                    const type = btn.dataset.type;
                    btn.classList.add('active-' + type);
                    document.getElementById('tradeType').value = type;
                });
            });
        }

        if (tradeForm) {
            tradeForm.addEventListener('submit', (e) => this.submitTrade(e));
        }

        this.fetchPrice();
        this.priceInterval = setInterval(() => this.fetchPrice(), 8_000);
    },

    async fetchPrice() {
        try {
            const res  = await fetch(`/api/prices.php?symbol=${this.currentSymbol}`);
            const data = await res.json();
            if (!data.price) return;

            this.currentPrice = parseFloat(data.price);
            const priceEl = document.getElementById('tradeLivePrice');
            if (priceEl) priceEl.textContent = '$' + this.currentPrice.toFixed(2);

            this.updateTotal();
        } catch {  /* silent fail */ }
    },

    updateTotal() {
        const qty     = parseFloat(document.getElementById('tradeQty')?.value || 0);
        const totalEl = document.getElementById('tradeTotal');
        if (totalEl) totalEl.textContent = '$' + (qty * this.currentPrice).toFixed(2);
    },

    async submitTrade(e) {
        e.preventDefault();
        const form = e.target;
        const btn  = form.querySelector('[type=submit]');

        btn.classList.add('btn-loading');
        btn.disabled = true;

        try {
            const res  = await fetch('/api/trade.php', {
                method: 'POST',
                body:   new FormData(form),
            });
            const data = await res.json();

            showToast(data.message, data.success ? 'success' : 'error');

            if (data.success) {
                form.reset();
                // Refresh balance display
                const balEl = document.getElementById('userBalance');
                if (balEl && data.new_balance !== undefined) {
                    balEl.textContent = '$' + parseFloat(data.new_balance).toFixed(2);
                }
                // Reload portfolio table
                location.reload();
            }
        } catch {
            showToast('Network error. Please try again.', 'error');
        } finally {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
        }
    },
};

// ── Toast notification ────────────────────────────────────────
function showToast(message, type = 'info') {
    const container = document.querySelector('.flash-container') || (() => {
        const el = document.createElement('div');
        el.className = 'flash-container';
        document.body.appendChild(el);
        return el;
    })();

    const toast = document.createElement('div');
    toast.className = `alert alert-${type}`;
    toast.innerHTML = `${message} <button class="alert-close" onclick="this.parentElement.remove()">×</button>`;
    container.appendChild(toast);

    setTimeout(() => toast.remove(), 5000);
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('portfolioChart') || document.querySelector('.dashboard-layout')) {
        Dashboard.init();
    }
    if (document.getElementById('tradeForm')) {
        TradingPanel.init();
    }
});

window.showToast = showToast;
