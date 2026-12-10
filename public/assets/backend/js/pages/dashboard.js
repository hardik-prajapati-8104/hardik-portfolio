/**
 * Dashboard page module (classic script). Loaded on demand by admin.js after
 * lib/chart.umd.min.js. Mounted on every visit to the dashboard, unmounted when
 * the user navigates away (so the chart never leaks between AJAX page views).
 */
(function () {
    'use strict';
    var chart = null, onTheme = null, rafId = 0;

    var dark = function () { return document.documentElement.getAttribute('data-bs-theme') === 'dark'; };
    var palette = function () { return { grid: dark() ? 'rgba(255,255,255,.07)' : 'rgba(0,0,0,.06)', text: dark() ? '#A1A1AA' : '#71717A' }; };

    function mount() {
        unmount();
        var el = document.getElementById('monthlyChart');
        if (!el || !window.Chart) { return; }

        // animate the segmented overview bar
        rafId = requestAnimationFrame(function () {
            document.querySelectorAll('.seg-bar > span[data-w]').forEach(function (s) { s.style.width = s.dataset.w + '%'; });
        });

        var initial = JSON.parse(el.dataset.chart);
        var ctx = el.getContext('2d');
        var gradient = function (color) {
            var g = ctx.createLinearGradient(0, 0, 0, el.parentElement.clientHeight || 320);
            g.addColorStop(0, color + '55'); g.addColorStop(1, color + '00');
            return g;
        };
        var font = { family: 'Roboto' };

        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: initial.labels,
                datasets: [
                    { label: 'All enquiries', data: initial.total, borderColor: '#3B5B4E', backgroundColor: gradient('#3B5B4E'), fill: true, tension: .38, borderWidth: 2.5, pointRadius: 3, pointHoverRadius: 6, pointBackgroundColor: '#3B5B4E' },
                    { label: 'Completed', data: initial.completed, borderColor: '#B9BFBB', backgroundColor: 'rgba(160, 168, 163, .22)', fill: true, tension: .38, borderWidth: 1.5, pointRadius: 0, pointHoverRadius: 5 },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                animation: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 18, color: palette().text, font: font } },
                    tooltip: { backgroundColor: '#1F2623', padding: 12, cornerRadius: 10, titleFont: font, bodyFont: font },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: palette().text, font: font } },
                    y: { beginAtZero: true, grid: { color: palette().grid }, border: { display: false }, ticks: { precision: 0, color: palette().text, font: font } },
                },
            },
        });

        var recolor = function () {
            if (!chart) { return; }
            var p = palette();
            chart.options.scales.x.ticks.color = p.text;
            chart.options.scales.y.ticks.color = p.text;
            chart.options.scales.y.grid.color = p.grid;
            chart.options.plugins.legend.labels.color = p.text;
            chart.data.datasets[1].borderColor = dark() ? '#6B7571' : '#B9BFBB';
            chart.data.datasets[0].borderColor = chart.data.datasets[0].pointBackgroundColor = dark() ? '#7FB59E' : '#3B5B4E';
            chart.update('none');
        };
        onTheme = recolor;
        document.addEventListener('themechange', onTheme);
        recolor();

        // year switcher (AJAX, no page refresh)
        var buttons = document.querySelectorAll('[data-year]');
        var total = document.getElementById('chartTotal');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.classList.contains('active')) { return; }
                buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
                el.parentElement.style.opacity = '.45';
                fetch(el.dataset.url + '?year=' + btn.dataset.year, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { if (!r.ok) { throw new Error(); } return r.json(); })
                    .then(function (d) {
                        if (!chart) { return; }
                        chart.data.labels = d.labels;
                        chart.data.datasets[0].data = d.total;
                        chart.data.datasets[1].data = d.completed;
                        chart.update();
                        if (total) { total.textContent = Number(d.sum).toLocaleString(); }
                    })
                    .catch(function () { if (window.toast) { window.toast('error', 'Could not load chart data.'); } })
                    .then(function () { el.parentElement.style.opacity = '1'; });
            });
        });
    }

    function unmount() {
        cancelAnimationFrame(rafId);
        if (onTheme) { document.removeEventListener('themechange', onTheme); onTheme = null; }
        if (chart) { chart.destroy(); chart = null; }
    }

    Admin.register('dashboard', { mount: mount, unmount: unmount });
})();
