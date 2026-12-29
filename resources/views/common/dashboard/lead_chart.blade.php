{{-- Lead performance by month. Needs: $labels, $generatedData, $convertedData. Loads Chart.js for the page. --}}
<section class="sxd-panel" aria-labelledby="sxd-chart-title">
    <div class="sxd-panel-head"><h2 id="sxd-chart-title">Lead performance</h2></div>
    <div class="sxd-chart"><canvas id="leadChart" role="img" aria-label="Leads generated and converted by month"></canvas></div>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        function fade(rgb) {
            return function (context) {
                var area = context.chart.chartArea;
                if (!area) return 'rgba(' + rgb + ',.15)';
                var fill = context.chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
                fill.addColorStop(0, 'rgba(' + rgb + ',.38)');
                fill.addColorStop(1, 'rgba(' + rgb + ',0)');
                return fill;
            };
        }
        function line(label, data, rgb) {
            return {
                label: label, data: data, borderColor: 'rgb(' + rgb + ')', backgroundColor: fade(rgb), fill: true,
                borderWidth: 3, cubicInterpolationMode: 'monotone', pointRadius: 4, pointHoverRadius: 6,
                pointBackgroundColor: '#fff', pointBorderColor: 'rgb(' + rgb + ')', pointBorderWidth: 2
            };
        }
        Chart.defaults.font.family = 'Nunito, "Segoe UI", sans-serif';
        Chart.defaults.color = '#5a6b82';
        new Chart(document.getElementById('leadChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [
                    line('Leads generated', {!! json_encode($generatedData) !!}, '59,111,224'),
                    line('Leads converted', {!! json_encode($convertedData) !!}, '23,133,74')
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'circle', boxHeight: 7 } } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, suggestedMax: 5, ticks: { precision: 0, maxTicksLimit: 6 }, grid: { color: '#e8edf4' }, border: { display: false } }
                }
            }
        });
    })();
</script>
