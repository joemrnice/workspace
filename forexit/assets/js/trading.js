/**
 * Forexit – Trading Page JavaScript
 * Full-page trade view with symbol chart
 */

'use strict';

const TradingPage = {
    chart:           null,
    currentSymbol:   null,
    currentPrice:    0,
    priceInterval:   null,

    init() {
        this.currentSymbol = new URLSearchParams(location.search).get('symbol') || 'AAPL';
        this.bindSymbolCards();
        this.loadSymbol(this.currentSymbol);
        this.bindTradeForm();
        this.bindTradeType();
    },

    bindSymbolCards() {
        document.querySelectorAll('[data-symbol-btn]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-symbol-btn]').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                this.loadSymbol(btn.dataset.symbolBtn);
            });
        });
    },

    bindTradeType() {
        document.querySelectorAll('.trade-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.trade-tab').forEach(b => b.className = 'trade-tab');
                const type = btn.dataset.type;
                btn.classList.add('active-' + type);
                if (document.getElementById('tradeType')) {
                    document.getElementById('tradeType').value = type;
                }
                const submitBtn = document.getElementById('tradeSubmitBtn');
                if (submitBtn) {
                    submitBtn.textContent = type === 'buy' ? 'Buy ' + this.currentSymbol : 'Sell ' + this.currentSymbol;
                    submitBtn.className   = 'btn btn-block btn-lg ' + (type === 'buy' ? 'btn-success' : 'btn-danger');
                }
            });
        });
    },

    async loadSymbol(symbol) {
        this.currentSymbol = symbol;
        clearInterval(this.priceInterval);

        // Update URL
        const url = new URL(location.href);
        url.searchParams.set('symbol', symbol);
        history.replaceState(null, '', url);

        await this.fetchPrice();
        await this.loadChart('1D');

        this.priceInterval = setInterval(() => this.fetchPrice(), 8_000);

        // Update active button text
        const btn = document.getElementById('tradeSubmitBtn');
        const type = document.getElementById('tradeType')?.value || 'buy';
        if (btn) {
            btn.textContent = (type === 'buy' ? 'Buy ' : 'Sell ') + symbol;
        }
    },

    async fetchPrice() {
        try {
            const res  = await fetch(`/api/prices.php?symbol=${this.currentSymbol}`);
            const data = await res.json();
            if (!data.price) return;

            this.currentPrice = parseFloat(data.price);
            const isUp = data.change_pct >= 0;

            const priceEl  = document.getElementById('symbolCurrentPrice');
            const changeEl = document.getElementById('symbolChange');
            const chgPEl   = document.getElementById('symbolChangePct');
            const highEl   = document.getElementById('symbolHigh');
            const lowEl    = document.getElementById('symbolLow');

            if (priceEl)  priceEl.textContent  = '$' + this.currentPrice.toFixed(2);
            if (changeEl) {
                changeEl.textContent = (isUp ? '+' : '') + parseFloat(data.change).toFixed(2);
                changeEl.className   = isUp ? 'text-green mono' : 'text-red mono';
            }
            if (chgPEl) {
                chgPEl.textContent = (isUp ? '+' : '') + parseFloat(data.change_pct).toFixed(2) + '%';
                chgPEl.className   = 'badge ' + (isUp ? 'badge-up' : 'badge-down');
            }
            if (highEl && data.high) highEl.textContent = '$' + parseFloat(data.high).toFixed(2);
            if (lowEl  && data.low)  lowEl.textContent  = '$' + parseFloat(data.low).toFixed(2);

            // Update live price in form
            const formPrice = document.getElementById('tradeLivePrice');
            if (formPrice) formPrice.textContent = '$' + this.currentPrice.toFixed(2);

            this.updateOrderTotal();
        } catch (e) {
            console.warn('Price fetch failed', e);
        }
    },

    async loadChart(range = '1D') {
        const canvas = document.getElementById('symbolChart');
        if (!canvas || !window.Chart) return;

        try {
            const res  = await fetch(`/api/prices.php?symbol=${this.currentSymbol}&history=1`);
            const data = await res.json();

            const labels = data.history?.map(h => {
                const d = new Date(h.recorded_at);
                return d.getHours() + ':' + String(d.getMinutes()).padStart(2, '0');
            }) || this.generateMockLabels();

            const values = data.history?.map(h => parseFloat(h.price))
                        || this.generateMockPrices(this.currentPrice, 48);

            const accentColor = '#00e5ff';
            const isPositive  = values.length > 1 && values[values.length - 1] >= values[0];
            const lineColor   = isPositive ? '#00e096' : '#ff4757';
            const fillColor   = isPositive ? 'rgba(0,224,150,0.05)' : 'rgba(255,71,87,0.05)';

            if (this.chart) { this.chart.destroy(); }

            this.chart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data:            values,
                        borderColor:     lineColor,
                        backgroundColor: fillColor,
                        borderWidth:     2,
                        pointRadius:     0,
                        pointHoverRadius:4,
                        fill:            true,
                        tension:         0.3,
                    }],
                },
                options: {
                    responsive:          true,
                    maintainAspectRatio: false,
                    animation:           { duration: 400 },
                    interaction:         { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => '$' + parseFloat(ctx.raw).toFixed(2),
                            },
                            backgroundColor: '#141920',
                            borderColor:     lineColor,
                            borderWidth:     1,
                            titleColor:      '#8896b3',
                            bodyColor:       '#f0f4ff',
                            titleFont:       { family: 'Space Mono', size: 10 },
                            bodyFont:        { family: 'Space Mono', size: 12 },
                        },
                    },
                    scales: {
                        x: {
                            grid:  { color: 'rgba(255,255,255,0.04)' },
                            ticks: { color: '#4d5a73', font: { family: 'Space Mono', size: 10 }, maxTicksLimit: 8 },
                        },
                        y: {
                            position: 'right',
                            grid:     { color: 'rgba(255,255,255,0.04)' },
                            ticks:    {
                                color: '#4d5a73',
                                font:  { family: 'Space Mono', size: 10 },
                                callback: (v) => '$' + v.toLocaleString(),
                            },
                        },
                    },
                },
            });
        } catch (e) {
            console.warn('Chart load failed', e);
        }
    },

    generateMockLabels() {
        return Array.from({ length: 48 }, (_, i) => {
            const h = Math.floor(i / 2);
            const m = i % 2 === 0 ? '00' : '30';
            return `${9 + Math.floor(h / 2)}:${m}`;
        });
    },

    generateMockPrices(base, count) {
        const prices = [base];
        for (let i = 1; i < count; i++) {
            const change = (Math.random() - 0.48) * base * 0.003;
            prices.push(Math.max(prices[i - 1] + change, base * 0.9));
        }
        return prices;
    },

    bindTradeForm() {
        const qtyInput = document.getElementById('tradeQty');
        const form     = document.getElementById('tradeFormFull');

        if (qtyInput) qtyInput.addEventListener('input', () => this.updateOrderTotal());

        if (form) {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = form.querySelector('[type=submit]');
                btn.classList.add('btn-loading');
                btn.disabled = true;

                try {
                    const body = new FormData(form);
                    body.set('symbol', this.currentSymbol);

                    const res  = await fetch('/api/trade.php', { method: 'POST', body });
                    const data = await res.json();

                    showToast(data.message, data.success ? 'success' : 'error');

                    if (data.success) {
                        form.reset();
                        const balEl = document.getElementById('userBalance');
                        if (balEl && data.new_balance !== undefined) {
                            balEl.textContent = '$' + parseFloat(data.new_balance).toFixed(2);
                        }
                        // Reload portfolio section
                        this.reloadPortfolioSection();
                    }
                } catch {
                    showToast('Network error. Please try again.', 'error');
                } finally {
                    btn.classList.remove('btn-loading');
                    btn.disabled = false;
                }
            });
        }
    },

    updateOrderTotal() {
        const qty     = parseFloat(document.getElementById('tradeQty')?.value || 0);
        const totalEl = document.getElementById('tradeTotal');
        if (totalEl && !isNaN(qty)) {
            totalEl.textContent = '$' + (qty * this.currentPrice).toFixed(2);
        }
    },

    async reloadPortfolioSection() {
        // Simple page reload to reflect new portfolio state
        setTimeout(() => location.reload(), 1200);
    },
};

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('symbolChart') || document.getElementById('tradeFormFull')) {
        TradingPage.init();
    }
});
