<x-app-layout>
    <x-slot name="header">
        <div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Blood Stock Overview</h1>
                <p class="text-sm text-gray-500 mt-0.5">Monitor system-wide blood inventory and critical shortages</p>
            </div>
        </div>
    </x-slot>

    <x-slot name="headerRight">
        <div class="bg-red-50 px-4 py-2 rounded-xl border border-red-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-red-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <div class="text-xs text-red-500 font-bold uppercase tracking-wider">Total System Units</div>
                <div class="text-xl font-black text-red-700 leading-none mt-0.5">{{ $totalSystemUnits }}</div>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Overall Stock Breakdown --}}
        <div class="lg:col-span-3 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-6 text-lg flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                Combined Stock by Blood Group
            </h3>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
                @foreach($overallStock as $group => $units)
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl p-4 border border-gray-100 shadow-sm text-center relative overflow-hidden group hover:shadow-md hover:border-red-200 transition-all">
                        <div class="text-xl font-black text-red-600 mb-1 group-hover:scale-110 transition-transform">{{ $group }}</div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-wide">{{ $units }} Units</div>
                        
                        @if($units < 10)
                            <div class="absolute top-0 right-0 w-8 h-8 bg-red-500 text-white flex items-center justify-center transform translate-x-3 -translate-y-3 rotate-45 shadow-sm">
                                <svg class="w-3 h-3 -rotate-45 ml-2 mt-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Critically Low Stock Alerts --}}
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-red-500"></div>
            <div class="p-5 border-b border-gray-100 bg-red-50/30 flex items-center justify-between">
                <h3 class="font-bold text-red-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Critical Shortages
                </h3>
                <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full">{{ $criticalBanks->count() }}</span>
            </div>
            
            <div class="p-4 max-h-[400px] overflow-y-auto">
                @forelse($criticalBanks as $critical)
                    <div class="mb-3 p-3 bg-red-50 rounded-xl border border-red-100">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="font-bold text-gray-900 text-sm">{{ $critical['bank']->name }}</h4>
                            <span class="text-xs font-black text-red-600 bg-red-100 px-2 py-0.5 rounded">{{ $critical['total_stock'] }} units</span>
                        </div>
                        <div class="text-xs text-gray-500 mb-2">{{ $critical['bank']->city ?? 'Location N/A' }}</div>
                        <a href="{{ route('admin.blood_banks.index') }}" class="text-xs text-red-600 font-medium hover:underline flex items-center gap-1">
                            Contact Bank <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center flex flex-col items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="font-medium text-gray-800">No Critical Shortages</div>
                        <div class="text-xs text-gray-500">All banks have minimum > 20 units.</div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Blood Banks Summary --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">All Blood Banks Status</h3>
            </div>
            
            <div class="overflow-x-auto max-h-[400px] overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-gray-50">
                        <tr class="border-b border-gray-100">
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Bank Name</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Location</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Total Stock</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($bloodBanks as $bank)
                            @php
                                $total = (int) ($bank->total_stock_units ?? 0);
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $bank->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $bank->city ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold {{ $total < 20 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $total }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($bank->is_verified)
                                        <span class="text-green-600 font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Verified
                                        </span>
                                    @else
                                        <span class="text-yellow-600 font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
