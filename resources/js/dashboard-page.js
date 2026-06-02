import Chart from 'chart.js/auto';
import gsap from 'gsap';

const numberLocale = () => {
    const lang = document.documentElement.lang || 'fr';
    return lang.replace('_', '-');
};

const currency = (n) =>
    new Intl.NumberFormat(numberLocale(), { maximumFractionDigits: 2 }).format(Number(n));

function skeletonForCanvas(canvas) {
    const wrap = canvas?.parentElement;
    if (!wrap) {
        return;
    }
    wrap.querySelector('[data-skeleton]')?.classList.remove('hidden');
    canvas.classList.add('opacity-0');
}

function revealCanvas(canvas) {
    const wrap = canvas?.parentElement;
    if (!wrap) {
        return;
    }
    wrap.querySelector('[data-skeleton]')?.classList.add('hidden');
    if (canvas) {
        canvas.classList.remove('opacity-0');
        gsap.fromTo(canvas, { opacity: 0, y: 8 }, { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' });
    }
}

export async function initDashboard(root) {
    const $ = (sel) => root.querySelector(sel);
    const chartsUrl = root.dataset.chartsUrl;
    const mode = root.dataset.mode ?? 'full';

    let chartI18n = {};
    if (root.dataset.chartI18n) {
        try {
            chartI18n = JSON.parse(root.dataset.chartI18n);
        } catch {
            chartI18n = {};
        }
    }

    const lineCanvas = $('[data-chart-line]');
    const barCanvas = $('[data-chart-bar]');
    const weekCanvas = $('[data-chart-bar-weeks]');
    skeletonForCanvas(lineCanvas);
    skeletonForCanvas(barCanvas);
    skeletonForCanvas(weekCanvas);

    const res = await fetch(chartsUrl, { headers: { Accept: 'application/json' } });
    const data = await res.json();

    const stockLabels = data.stock_evolution.map((d) => d.date.slice(5));
    const stockValues = data.stock_evolution.map((d) => d.stock);

    const isDark = document.documentElement.classList.contains('dark');
    const grid = isDark ? 'rgba(148,163,184,0.12)' : 'rgba(15,23,42,0.08)';
    const text = isDark ? '#94a3b8' : '#64748b';
    const lineColor = '#06b6d4';
    const lineFill = 'rgba(6,182,212,0.2)';

    if (lineCanvas) {
        new Chart(lineCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: stockLabels,
                datasets: [
                    {
                        label: chartI18n.cumulativeStock ?? 'Stock cumulé (t)',
                        data: stockValues,
                        borderColor: lineColor,
                        backgroundColor: lineFill,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 0,
                        borderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: text, maxTicksLimit: 8 }, grid: { color: grid } },
                    y: { ticks: { color: text }, grid: { color: grid } },
                },
            },
        });
    }

    const barLabels = data.tonnage_by_day.map((d) => d.label);
    const incoming = data.tonnage_by_day.map((d) => d.incoming);
    const outgoing = data.tonnage_by_day.map((d) => d.outgoing);
    const transfer = data.tonnage_by_day.map((d) => d.transfer);

    if (barCanvas) {
        new Chart(barCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [
                    {
                        label: chartI18n.incoming ?? 'Entrées',
                        data: incoming,
                        backgroundColor: '#22c55e',
                        borderRadius: 6,
                    },
                    {
                        label: chartI18n.outgoing ?? 'Sorties',
                        data: outgoing,
                        backgroundColor: '#f97316',
                        borderRadius: 6,
                    },
                    {
                        label: chartI18n.transfer ?? 'Transfert',
                        data: transfer,
                        backgroundColor: '#06b6d4',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { labels: { color: text } },
                },
                scales: {
                    x: { stacked: true, ticks: { color: text }, grid: { display: false } },
                    y: { stacked: true, ticks: { color: text }, grid: { color: grid } },
                },
            },
        });
    }

    const weekData = data.tonnage_by_week || [];
    if (weekCanvas && weekData.length) {
        new Chart(weekCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: weekData.map((d) => d.label),
                datasets: [
                    {
                        label: chartI18n.throughputWeek ?? 'Débit (t)',
                        data: weekData.map((d) => d.total),
                        backgroundColor: 'rgba(6,182,212,0.55)',
                        borderRadius: 8,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: text }, grid: { display: false } },
                    y: { ticks: { color: text }, grid: { color: grid } },
                },
            },
        });
    }

    revealCanvas(lineCanvas);
    revealCanvas(barCanvas);
    revealCanvas(weekCanvas);

    const setText = (id, val) => {
        const el = root.querySelector(`#${id}`);
        if (el) {
            el.textContent = currency(val);
        }
    };

    setText('kpiIncomingDay', data.tonnage.daily.incoming);
    setText('kpiOutgoingDay', data.tonnage.daily.outgoing);
    setText('kpiTotalDay', data.tonnage.daily.total_throughput);

    setText('kpiIncomingWeek', data.tonnage.weekly.incoming);
    setText('kpiOutgoingWeek', data.tonnage.weekly.outgoing);
    setText('kpiTotalWeek', data.tonnage.weekly.total_throughput);

    setText('kpiIncomingMonth', data.tonnage.monthly.incoming);
    setText('kpiOutgoingMonth', data.tonnage.monthly.outgoing);
    setText('kpiTotalMonth', data.tonnage.monthly.total_throughput);

    if (mode === 'charts-only') {
        return;
    }

    const animateCounter = (el, target) => {
        if (!el) {
            return;
        }
        const end = Number(target);
        const obj = { v: 0 };
        gsap.to(obj, {
            v: end,
            duration: 1.1,
            ease: 'power2.out',
            onUpdate: () => {
                el.textContent = currency(obj.v);
            },
        });
    };

    animateCounter($('#kpiFlows'), root.dataset.flows);
    animateCounter($('#kpiStock'), root.dataset.stock);
    animateCounter($('#kpiTonnage'), root.dataset.tonnage);
}
