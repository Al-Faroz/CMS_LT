const palette = [
    '#176b4a',
    '#3978a8',
    '#d28a35',
    '#8b6bb1',
    '#c65d65',
    '#4f9b98',
    '#87934b',
    '#68758a',
];

function readChartTable(table) {
    const headerCells = Array.from(table.tHead?.rows?.[0]?.cells ?? []);
    const seriesNames = headerCells.slice(1).map((cell) => cell.textContent.trim());
    const rows = Array.from(table.tBodies?.[0]?.rows ?? []);
    const labels = rows.map((row) => row.cells[0]?.textContent.trim() ?? '');

    const datasets = seriesNames.map((label, seriesIndex) => ({
        label,
        data: rows.map((row) => {
            const rawValue = row.cells[seriesIndex + 1]?.textContent.trim() ?? '';
            if (rawValue === '') return null;
            const value = Number(rawValue);
            return Number.isFinite(value) ? value : null;
        }),
        backgroundColor: palette[seriesIndex % palette.length],
        borderColor: palette[seriesIndex % palette.length],
        borderWidth: 2,
        tension: 0.25,
    }));

    return { labels, datasets };
}

function renderChart(container, Chart) {
    const canvas = container.querySelector('canvas');
    const table = container.querySelector('table');
    if (!(canvas instanceof HTMLCanvasElement) || !(table instanceof HTMLTableElement)) return;

    const chartType = container.dataset.chartType;
    if (!['bar', 'line', 'pie', 'doughnut'].includes(chartType)) return;

    const chartData = readChartTable(table);
    if (chartData.labels.length === 0 || chartData.datasets.length === 0) return;

    let datasets = chartData.datasets;
    if (chartType === 'pie' || chartType === 'doughnut') {
        const firstSeries = datasets[0];
        datasets = [{
            ...firstSeries,
            backgroundColor: chartData.labels.map((_, index) => palette[index % palette.length]),
            borderColor: '#ffffff',
            borderWidth: 2,
        }];
    }

    new Chart(canvas, {
        type: chartType,
        data: {
            labels: chartData.labels,
            datasets,
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: chartType === 'pie' || chartType === 'doughnut' || datasets.length > 1,
                    position: 'bottom',
                },
            },
            scales: chartType === 'pie' || chartType === 'doughnut'
                ? {}
                : { y: { beginAtZero: true } },
        },
    });

    const fallback = container.querySelector('.object-chart-fallback');
    if (fallback) {
        fallback.textContent = 'Grafik interaktif ditampilkan di atas. Tabel data lengkap tetap tersedia sebagai alternatif aksesibel.';
    }

    if ((chartType === 'pie' || chartType === 'doughnut') && chartData.datasets.length > 1) {
        const note = document.createElement('p');
        note.className = 'object-chart-note';
        note.textContent = 'Pie dan Doughnut menampilkan seri pertama; seluruh seri tetap tersedia dalam tabel.';
        fallback?.after(note);
    }
}

async function initializeCharts() {
    const containers = Array.from(document.querySelectorAll('.object-chart-data[data-chart-type]'));
    if (containers.length === 0) return;

    try {
        const { default: Chart } = await import('chart.js/auto');
        containers.forEach((container) => {
            try {
                renderChart(container, Chart);
            } catch {
                // Keep the server-rendered accessible table available if chart rendering fails.
            }
        });
    } catch {
        // The server-rendered accessible table remains the fallback if the chart chunk cannot load.
    }
}

async function initializeStatistics() {
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
    if (reducedMotion) return;

    const elements = Array.from(document.querySelectorAll('.object-stat-value[data-countup-value]'));
    if (elements.length === 0) return;

    try {
        const { CountUp } = await import('countup.js');
        elements.forEach((element) => {
            const endValue = Number(element.dataset.countupValue);
            const decimalPlaces = Number.parseInt(element.dataset.countupDecimals ?? '0', 10);
            if (!Number.isFinite(endValue) || !Number.isInteger(decimalPlaces) || decimalPlaces < 0) return;

            const counter = new CountUp(element, endValue, {
                startVal: 0,
                decimalPlaces,
                duration: 1.8,
                useGrouping: false,
                useEasing: true,
                autoAnimate: true,
                autoAnimateOnce: true,
            });

            if (counter.error) {
                element.textContent = element.dataset.countupValue ?? '';
            }
        });
    } catch {
        // Keep the server-rendered metric values if the CountUp chunk cannot load.
    }
}

void initializeCharts();
void initializeStatistics();
