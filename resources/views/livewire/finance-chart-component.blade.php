<div
    wire:init="loadChartData"
    x-data="{
        initChart(data) {
            const canvas = this.$refs.canvas;
            const existingChart = Chart.getChart(canvas);
            if (existingChart) {
                existingChart.destroy();
            }

            new Chart(canvas, {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#374151', // text-gray-700
                                callback: function(value) {
                                    return value + ' FCFA';
                                }
                            }
                        },
                        x: {
                            ticks: {
                                color: '#374151', // text-gray-700
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: '#374151' // text-gray-700
                            }
                        }
                    }
                }
            });
        }
    }"
    @update-chart.window="initChart($event.detail.data)"
>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Ventes des 12 derniers mois</h3>
        <div wire:ignore>
            <canvas x-ref="canvas"></canvas>
        </div>
    </div>
</div>
