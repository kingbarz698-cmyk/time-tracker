/* reports.js */

const loadChartJs = () => {
    return new Promise((resolve) => {
        if (window.Chart) return resolve();
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';
        script.onload = resolve;
        document.head.appendChild(script);
    });
};

const getCssVar = (v) => getComputedStyle(document.documentElement).getPropertyValue(v).trim();

const initCharts = () => {
    const d = window.chartData;
    if (!d) return;

    Chart.defaults.color          = getCssVar('--text-muted');
    Chart.defaults.borderColor    = getCssVar('--border');
    Chart.defaults.font.family    = getCssVar('--font-body');
    Chart.defaults.font.size      = 12;

    // Weekly bar chart
    const weeklyCtx = document.getElementById('weeklyChart');
    if (weeklyCtx) {
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [
                    {
                        label: 'Kuliah',
                        data: d.kuliah,
                        backgroundColor: 'rgba(96,165,250,0.7)',
                        borderColor: '#60a5fa',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                    {
                        label: 'Kerja',
                        data: d.kerja,
                        backgroundColor: 'rgba(52,211,153,0.7)',
                        borderColor: '#34d399',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                    {
                        label: 'Pribadi',
                        data: d.pribadi,
                        backgroundColor: 'rgba(251,191,36,0.7)',
                        borderColor: '#fbbf24',
                        borderWidth: 1,
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, padding: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${ctx.raw}j`
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: false,
                        grid: { display: false },
                        ticks: { maxRotation: 0 }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => `${v}j`
                        }
                    }
                }
            }
        });
    }

    // Donut chart
    const donutCtx = document.getElementById('donutChart');
    if (donutCtx && d.monthly.labels.length > 0) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: d.monthly.labels,
                datasets: [{
                    data:            d.monthly.values,
                    backgroundColor: d.monthly.colors.map(c => c + 'cc'),
                    borderColor:     d.monthly.colors,
                    borderWidth:     2,
                    hoverOffset:     4,
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.label}: ${ctx.raw}j`
                        }
                    }
                }
            }
        });
    } else if (donutCtx) {
        const ctx2d = donutCtx.getContext('2d');
        ctx2d.fillStyle = getCssVar('--text-muted');
        ctx2d.font      = '13px DM Sans, sans-serif';
        ctx2d.textAlign = 'center';
        ctx2d.fillText('Belum ada data', 100, 105);
    }
};

document.addEventListener('DOMContentLoaded', async () => {
    await loadChartJs();
    initCharts();
});
