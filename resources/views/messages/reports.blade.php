<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Relatórios de Mensagens') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Seção de estatísticas gerais -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas dos Últimos 7 Dias</h3>
                        
                        <div class="bg-white shadow-md rounded-lg overflow-hidden">
                            <div class="p-4 sm:p-6">
                                <div style="height: 250px;">
                                    <!-- Esta div será substituída pelo gráfico -->
                                    <canvas id="dailyStatsChart"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 sm:px-6">
                                <div class="flex justify-between text-sm text-gray-500">
                                    <div>Total: <span class="font-bold">{{ $dailyStats->sum('total') }}</span> mensagens</div>
                                    <div>Enviadas: <span class="font-bold text-green-600">{{ $dailyStats->sum('sent') }}</span> mensagens</div>
                                    <div>Falhas: <span class="font-bold text-red-600">{{ $dailyStats->sum('failed') }}</span> mensagens</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seção de estatísticas por instância -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Desempenho por Instância</h3>
                        
                        <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Instância
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Enviadas
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Falhas
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Taxa de Sucesso
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($instanceStats as $stat)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $stat->instance->name ?? 'Instância desconhecida' }}</div>
                                                <div class="text-sm text-gray-500">{{ $stat->instance->phone ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $stat->total }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-green-600">{{ $stat->sent }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-red-600">{{ $stat->failed }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($stat->total > 0)
                                                    <div class="flex items-center">
                                                        @php
                                                            $successRate = round(($stat->sent / $stat->total) * 100);
                                                            $barColor = $successRate > 90 ? 'bg-green-500' : ($successRate > 70 ? 'bg-yellow-500' : 'bg-red-500');
                                                        @endphp
                                                        <div class="flex-1 h-2 bg-gray-200 rounded-full mr-2 w-32">
                                                            <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $successRate }}%"></div>
                                                        </div>
                                                        <span class="text-sm font-medium">{{ $successRate }}%</span>
                                                    </div>
                                                @else
                                                    <span class="text-sm text-gray-500">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts para o gráfico -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('dailyStatsChart').getContext('2d');
            
            // Dados para o gráfico
            const dailyStats = @json($dailyStats);
            
            // Extrair datas e valores
            const dates = dailyStats.map(stat => {
                const date = new Date(stat.date);
                return date.toLocaleDateString('pt-BR');
            });
            
            const totals = dailyStats.map(stat => stat.total);
            const sent = dailyStats.map(stat => stat.sent);
            const failed = dailyStats.map(stat => stat.failed);
            
            // Criar o gráfico
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'Total',
                            data: totals,
                            backgroundColor: 'rgba(59, 130, 246, 0.5)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Enviadas',
                            data: sent,
                            backgroundColor: 'rgba(16, 185, 129, 0.5)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Falhas',
                            data: failed,
                            backgroundColor: 'rgba(239, 68, 68, 0.5)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
