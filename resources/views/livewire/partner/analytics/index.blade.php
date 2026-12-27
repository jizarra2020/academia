<div>
    @section('title', 'Analíticas')

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Analíticas Detalladas</h1>
            <p class="text-gray-400 text-sm">Monitorea el rendimiento de tus productos y ventas.</p>
        </div>
        <div class="flex items-center gap-2 bg-dark-card border border-dark-border rounded-lg p-1">
            <button class="px-3 py-2 text-gray-400 hover:text-white transition-colors">
                <ion-icon name="calendar-outline"></ion-icon>
            </button>
            <span class="text-sm text-white font-medium px-2">{{ $dateRange }}</span>
            <button class="px-3 py-2 text-gray-400 hover:text-white transition-colors border-l border-dark-border">
                <ion-icon name="chevron-down-outline"></ion-icon>
            </button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Visitas Totales (Est.)</p>
            <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($totalVisits) }}</h3>
            <p class="text-xs text-gray-500 mt-2">-- vs mes anterior</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Conv. Global</p>
            <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($globalConversion, 2) }}%</h3>
            <p class="text-xs text-gray-500 mt-2">Visitas a Ventas</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Ticket Promedio</p>
            <h3 class="text-3xl font-bold text-gold-400 mb-1">${{ number_format($avgTicket, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Por venta realizada</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Tasa de Reembolso</p>
            <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($refundRate, 2) }}%</h3>
            <p class="text-xs text-gray-500 mt-2">De transacciones totales</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Tráfico vs Ventas (Últimos 30 días)</h3>
            <div class="relative h-64 w-full" wire:ignore>
                <canvas id="trafficSalesChart"></canvas>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Fuentes de Tráfico</h3>
            <div class="relative h-64 w-full flex items-center justify-center" wire:ignore>
                <canvas id="sourcesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden mb-8">
        <div class="p-6 border-b border-dark-border flex justify-between items-center">
            <h3 class="font-bold text-white text-lg">Rendimiento por Contenido</h3>
            <button class="text-sm text-gold-400 hover:text-white transition-colors font-medium">Exportar CSV</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Título</th>
                        <th class="px-6 py-4 text-center">Tipo</th>
                        <th class="px-6 py-4 text-center">Vistas</th>
                        <th class="px-6 py-4 text-center">Ventas</th>
                        <th class="px-6 py-4 text-center">Conv.</th>
                        <th class="px-6 py-4 text-right">Ingresos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($contentPerformance as $item)
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4 text-white font-medium truncate max-w-xs" title="{{ $item->title }}">{{ $item->title }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded">{{ $item->type }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">{{ number_format($item->views) }}</td>
                        <td class="px-6 py-4 text-center">{{ number_format($item->sales) }}</td>
                        <td class="px-6 py-4 text-center">{{ number_format($item->conversion, 2) }}%</td>
                        <td class="px-6 py-4 text-right text-gold-400 font-bold">${{ number_format($item->revenue, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="6" class="px-6 py-8 text-center text-gray-500">No hay datos de contenido disponibles.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        document.addEventListener('livewire:initialized', () => {
            const chartData = @json($chartData);
            const trafficSources = @json($trafficSources);

            const ctx1 = document.getElementById('trafficSalesChart');
            if (ctx1) {
                new Chart(ctx1.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Ventas',
                                data: chartData.sales,
                                borderColor: '#fbbf24',
                                backgroundColor: 'rgba(251, 191, 36, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#fbbf24',
                                borderWidth: 2
                            },
                            {
                                label: 'Visitas (Simulado)',
                                data: chartData.visits,
                                borderColor: '#3b82f6',
                                backgroundColor: 'transparent',
                                tension: 0.4,
                                borderWidth: 2,
                                borderDash: [5, 5]
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { labels: { color: '#9ca3af' } }
                        },
                        scales: {
                            y: {
                                grid: { color: '#374151' },
                                ticks: { color: '#9ca3af' },
                                beginAtZero: true
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#9ca3af', maxTicksLimit: 10 }
                            }
                        }
                    }
                });
            }

            const ctx2 = document.getElementById('sourcesChart');
            if (ctx2) {
                new Chart(ctx2.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(trafficSources),
                        datasets: [{
                            data: Object.values(trafficSources),
                            backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#a855f7'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { color: '#9ca3af' }
                            }
                        },
                        cutout: '70%'
                    }
                });
            }
        });
    </script>
</div>
