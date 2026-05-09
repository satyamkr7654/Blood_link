<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">📊 Analytics Dashboard</h1>
        <p class="text-sm text-gray-500 mt-0.5">Performance & insights for {{ $bloodBank->name }}</p>
    </x-slot>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-sm text-gray-500 font-medium">Total Requests</span>
            </div>
            <div class="text-3xl font-bold text-gray-800">{{ $totalReceived }}</div>
            <div class="text-xs text-gray-400 mt-1">Received this bank</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-sm text-gray-500 font-medium">Fulfilled</span>
            </div>
            <div class="text-3xl font-bold text-green-600">{{ $totalFulfilled }}</div>
            <div class="text-xs text-gray-400 mt-1">By this blood bank</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-sm text-gray-500 font-medium">Pending</span>
            </div>
            <div class="text-3xl font-bold text-yellow-600">{{ $totalPending }}</div>
            <div class="text-xs text-gray-400 mt-1">System-wide pending</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <span class="text-sm text-gray-500 font-medium">Fulfillment Rate</span>
            </div>
            <div class="text-3xl font-bold text-purple-600">{{ $fulfillmentRate }}%</div>
            <div class="text-xs text-gray-400 mt-1">Of all requests</div>
        </div>
    </div>

    {{-- ── Most Demanded + Monthly Graph ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Most Demanded Blood Group --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span>🩸</span> Most Demanded Group
            </h3>
            @if($mostDemanded)
                <div class="flex flex-col items-center justify-center py-4">
                    <div class="w-24 h-24 bg-red-50 border-4 border-red-200 rounded-full flex items-center justify-center mb-3">
                        <span class="text-2xl font-black text-red-600">{{ $mostDemanded->required_group }}</span>
                    </div>
                    <div class="text-gray-500 text-sm">{{ $mostDemanded->total }} pending requests</div>
                </div>
            @else
                <div class="text-center py-8 text-gray-400 text-sm">No pending requests</div>
            @endif

            {{-- Blood group breakdown --}}
            @if($groupBreakdown->count())
                <div class="mt-4 space-y-2">
                    <div class="text-xs font-medium text-gray-500 mb-2">Your fulfillments by group:</div>
                    @foreach($groupBreakdown as $item)
                        <div class="flex items-center gap-2">
                            <span class="w-8 text-xs font-bold text-red-600">{{ $item->required_group }}</span>
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $groupBreakdown->max('total') > 0 ? ($item->total / $groupBreakdown->max('total')) * 100 : 0 }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500 w-6 text-right">{{ $item->total }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Monthly Fulfillment Graph --}}
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span>📈</span> Monthly Fulfillments (Last 6 Months)
            </h3>
            <div class="relative h-52">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Chart.js CDN + Script --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [{
                    label: 'Requests Fulfilled',
                    data: @json($counts),
                    backgroundColor: 'rgba(220, 38, 38, 0.15)',
                    borderColor: 'rgba(220, 38, 38, 0.9)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => `${ctx.parsed.y} request(s) fulfilled`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
