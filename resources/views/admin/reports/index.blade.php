<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
        <p class="text-sm text-gray-500 mt-0.5">BloodLink system data and insights</p>
    </x-slot>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Donut Chart: Blood Group Demand --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 text-lg">Overall Blood Group Demand</h3>
            <div class="relative h-64 w-full flex justify-center">
                <canvas id="bloodGroupDemandChart"></canvas>
            </div>
        </div>

        {{-- Top Requested Groups --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-center">
            <h3 class="font-bold text-gray-800 mb-4 text-lg">Top 5 Most Requested Groups</h3>
            <div class="space-y-4">
                @foreach($topBloodGroups as $group)
                    <div class="flex items-center">
                        <div class="w-12 text-center font-bold text-red-600 bg-red-50 py-1 rounded-lg border border-red-100 mr-4">{{ $group->required_group }}</div>
                        <div class="flex-1">
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                @php $percentage = $topBloodGroups->first()->total > 0 ? ($group->total / $topBloodGroups->first()->total) * 100 : 0; @endphp
                                <div class="h-full bg-gradient-to-r from-red-400 to-red-600 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        <div class="w-12 text-right text-sm font-medium text-gray-600 ml-4">{{ $group->total }} reqs</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Line/Bar Chart: Monthly Requests --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="font-bold text-gray-800 mb-4 text-lg">Monthly Blood Requests (Last 6 Months)</h3>
            <div class="relative h-72 w-full">
                <canvas id="monthlyRequestsChart"></canvas>
            </div>
        </div>

        {{-- Bar Chart: Blood Bank Stock --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="font-bold text-gray-800 mb-4 text-lg">Top Blood Banks by Available Stock</h3>
            <div class="relative h-80 w-full">
                <canvas id="bloodBankStockChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 20, usePointStyle: true }
                    }
                }
            };

            // 1. Blood Group Demand Chart (Donut)
            const demandData = @json($bloodGroupDemand);
            const demandLabels = demandData.map(item => item.required_group);
            const demandCounts = demandData.map(item => item.total);
            
            new Chart(document.getElementById('bloodGroupDemandChart'), {
                type: 'doughnut',
                data: {
                    labels: demandLabels,
                    datasets: [{
                        data: demandCounts,
                        backgroundColor: [
                            '#ef4444', '#f97316', '#f59e0b', '#84cc16', 
                            '#10b981', '#06b6d4', '#3b82f6', '#8b5cf6'
                        ],
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: { ...chartOptions, cutout: '65%' }
            });

            // 2. Monthly Requests Chart (Line/Bar)
            const months = @json($months);
            const monthlyCounts = @json($monthlyCounts);

            new Chart(document.getElementById('monthlyRequestsChart'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Total Requests',
                        data: monthlyCounts,
                        backgroundColor: 'rgba(239, 68, 68, 0.8)',
                        borderColor: 'rgb(220, 38, 38)',
                        borderWidth: 1,
                        borderRadius: 6,
                        barPercentage: 0.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [4, 4] } },
                        x: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // 3. Blood Bank Stock Chart (Horizontal Bar)
            const stockData = @json($bloodBanksStock);
            const stockLabels = stockData.map(item => item.name);
            const stockCounts = stockData.map(item => item.total_stock);

            new Chart(document.getElementById('bloodBankStockChart'), {
                type: 'bar', // Horizontal bar is 'bar' with indexAxis: 'y'
                data: {
                    labels: stockLabels,
                    datasets: [{
                        label: 'Total Blood Units Available',
                        data: stockCounts,
                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                        borderColor: 'rgb(37, 99, 235)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { beginAtZero: true, grid: { borderDash: [4, 4] } },
                        y: { grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-app-layout>
