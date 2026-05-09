<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-800">Blood Bank Dashboard</h2>
            <p class="text-sm text-gray-400 mt-0.5">Welcome back, {{ $bloodBank->name ?? auth()->user()->name }}</p>
        </div>
    </x-slot>

    <style>
        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.1); }
        .quick-card { transition: transform .2s, box-shadow .2s; }
        .quick-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.09); }
        .blood-bar { transition: width .8s cubic-bezier(.4,0,.2,1); }
        @keyframes pulse-ring { 0%,100%{opacity:1} 50%{opacity:.5} }
        .pulse-dot { animation: pulse-ring 2s ease-in-out infinite; }
    </style>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(!$bloodBank)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <span class="text-2xl">⚠️</span>
            <div>
                <p class="font-semibold">Profile Incomplete</p>
                <p class="text-sm mt-0.5">Complete your blood bank profile to unlock all features.</p>
            </div>
            <a href="{{ route('blood_bank.profile.create') }}" class="ml-auto bg-yellow-500 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-yellow-600 transition-colors whitespace-nowrap">
                Complete Now →
            </a>
        </div>
    @else

    @if(!$bloodBank->is_verified)
        <div class="bg-orange-50 border border-orange-200 text-orange-800 px-5 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <span class="pulse-dot text-2xl">⏳</span>
            <div>
                <p class="font-semibold">Pending Verification</p>
                <p class="text-sm mt-0.5">Your blood bank is under admin review. Features will unlock after approval.</p>
            </div>
        </div>
    @endif

    {{-- ── Hero Banner ── --}}
    <div class="rounded-2xl mb-6 overflow-hidden relative"
         style="background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 45%, #ef4444 75%, #f97316 100%); min-height:150px;">

        {{-- Decorative blobs --}}
        <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.07);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;bottom:-50px;right:100px;width:130px;height:130px;background:rgba(255,255,255,.05);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;top:10px;left:45%;width:80px;height:80px;background:rgba(255,255,255,.04);border-radius:50%;pointer-events:none;"></div>

        {{-- Blood drop watermark --}}
        <div style="position:absolute;right:24px;top:50%;transform:translateY(-50%);opacity:0.08;pointer-events:none;">
            <svg style="width:120px;height:120px;fill:white;" viewBox="0 0 24 24">
                <path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/>
            </svg>
        </div>

        <div class="relative flex items-center justify-between" style="padding: 28px 28px 28px 48px;">
            <div>
                {{-- Verified badge --}}
                @if($bloodBank->is_verified)
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-3 text-xs font-semibold"
                         style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);backdrop-filter:blur(4px);">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Verified Blood Bank
                    </div>
                @endif

                <h1 class="text-white font-black leading-tight" style="font-size:28px;">{{ $bloodBank->name }}</h1>

                <p class="text-sm mt-2 flex items-center gap-1.5" style="color:rgba(255,255,255,0.75);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    {{ $bloodBank->address }}
                </p>

                {{-- Rating stars --}}
                @if($avgRating > 0)
                    <div class="flex items-center gap-1 mt-2.5">
                        @for($s=1;$s<=5;$s++)
                            <span style="font-size:15px; color:{{ $s <= round($avgRating) ? '#fbbf24' : 'rgba(255,255,255,0.25)' }};">★</span>
                        @endfor
                        <span class="text-xs ml-1 font-medium" style="color:rgba(255,255,255,0.85);">{{ $avgRating }} · {{ $totalRatings }} review{{ $totalRatings !== 1 ? 's' : '' }}</span>
                    </div>
                @else
                    <p class="text-xs mt-2" style="color:rgba(255,255,255,0.45);">No ratings yet</p>
                @endif
            </div>

            {{-- Right: Big stock number --}}
            <div class="text-right hidden md:flex flex-col items-end">
                <div class="text-xs uppercase tracking-widest mb-1 font-medium" style="color:rgba(255,255,255,0.6);">Total Blood Units</div>
                <div class="text-white font-black" style="font-size:72px; line-height:1; text-shadow:0 4px 20px rgba(0,0,0,0.2);">{{ $totalStock }}</div>
                <div class="text-xs mt-1" style="color:rgba(255,255,255,0.6);">units in stock</div>
                @if($lowStock > 0)
                    <div class="mt-2 flex items-center gap-1 text-xs font-semibold"
                         style="background:rgba(0,0,0,0.2);color:#fde68a;padding:4px 10px;border-radius:20px;">
                        ⚠️ {{ $lowStock }} groups low
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fef2f2;">
                    <svg class="w-5 h-5" style="color:#dc2626;" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fef2f2;color:#dc2626;">Stock</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $totalStock }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Total Units</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                    <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fffbeb;color:#d97706;">Alert</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $lowStock }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Low Stock Groups</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#f0fdf4;">
                    <svg class="w-5 h-5" style="color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#f0fdf4;color:#16a34a;">Done</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $fulfilledRequests }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Requests Fulfilled</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#f5f3ff;">
                    <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                @if($pendingTransfers > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full font-bold" style="background:#7c3aed;color:white;">{{ $pendingTransfers }} New</span>
                @else
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#f5f3ff;color:#7c3aed;">Transfer</span>
                @endif
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $totalEvents }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Events Organized</div>
        </div>

    </div>

    {{-- ── Middle: Quick Links + Blood Stock Levels ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- Quick Links --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span style="width:6px;height:20px;background:#dc2626;border-radius:3px;display:inline-block;"></span>
                Quick Actions
            </h3>
            <div class="grid grid-cols-2 gap-3">

                <a href="{{ route('blood_bank.stock.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center"
                   style="background:#fef2f2;border-color:#fecaca;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#dc2626;">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#dc2626;">Update Stock</span>
                </a>

                <a href="{{ route('blood_bank.requests.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center"
                   style="background:#fff7ed;border-color:#fed7aa;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#ea580c;">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#ea580c;">
                        Blood Requests
                        @if($pendingRequests > 0)
                            <span class="ml-1 inline-flex items-center justify-center w-4 h-4 bg-orange-500 text-white rounded-full text-xs font-black">{{ $pendingRequests }}</span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('blood_bank.transfers.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center relative"
                   style="background:#f5f3ff;border-color:#ddd6fe;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#7c3aed;">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#7c3aed;">
                        Transfers
                        @if($pendingTransfers > 0)
                            <span class="ml-1 inline-flex items-center justify-center w-4 h-4 bg-purple-600 text-white rounded-full text-xs font-black">{{ $pendingTransfers }}</span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('blood_bank.analytics.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center"
                   style="background:#f0fdf4;border-color:#bbf7d0;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#16a34a;">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#16a34a;">Analytics</span>
                </a>

                <a href="{{ route('blood_bank.records.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center"
                   style="background:#fffbeb;border-color:#fde68a;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#d97706;">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#d97706;">Digital Records</span>
                </a>

                <a href="{{ route('blood_bank.ratings.index') }}" class="quick-card flex flex-col items-center gap-2 p-4 rounded-xl border-2 text-center"
                   style="background:#fdf2f8;border-color:#f9a8d4;">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#be185d;">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold" style="color:#be185d;">
                        Ratings
                        @if($avgRating > 0)
                            <span class="block text-yellow-500 font-black">{{ $avgRating }}★</span>
                        @endif
                    </span>
                </a>

            </div>
        </div>

        {{-- Blood Stock Levels --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span style="width:6px;height:20px;background:#dc2626;border-radius:3px;display:inline-block;"></span>
                    Blood Stock Levels
                </h3>
                <a href="{{ route('blood_bank.stock.index') }}" class="text-xs text-red-600 hover:underline font-medium">Manage →</a>
            </div>

            @php
                $groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
                $maxUnits = $stocks->max('units_available') ?: 1;
            @endphp

            <div class="space-y-3">
                @foreach($groups as $g)
                    @php
                        $stock = $stocks->firstWhere('group_type', $g);
                        $units = $stock ? $stock->units_available : 0;
                        $pct   = min(100, ($units / max($maxUnits, 1)) * 100);
                        $color = $units == 0 ? '#ef4444' : ($units < 10 ? '#f97316' : '#16a34a');
                        $bg    = $units == 0 ? '#fef2f2' : ($units < 10 ? '#fff7ed' : '#f0fdf4');
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center font-black text-xs flex-shrink-0"
                             style="background:{{ $bg }}; color:{{ $color }};">
                            {{ $g }}
                        </div>
                        <div class="flex-1 rounded-full overflow-hidden" style="height:10px;background:#f3f4f6;">
                            <div class="blood-bar rounded-full" style="height:100%; width:{{ $pct }}%; background:{{ $color }};"></div>
                        </div>
                        <div class="w-10 text-right text-sm font-bold" style="color:{{ $color }};">{{ $units }}</div>
                    </div>
                @endforeach
            </div>

            @if($lowStock > 0)
                <div class="mt-4 flex items-center gap-2 bg-red-50 border border-red-100 rounded-xl px-3 py-2">
                    <span class="text-red-500 text-sm">⚠️</span>
                    <span class="text-red-700 text-xs font-medium">{{ $lowStock }} blood group{{ $lowStock > 1 ? 's' : '' }} critically low — restock needed</span>
                </div>
            @endif
        </div>

    </div>

    {{-- ── Bottom: Events & Events Row ── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#eff6ff;">
                <svg class="w-7 h-7" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <div class="text-3xl font-black text-gray-800">{{ $totalEvents }}</div>
                <div class="text-sm text-gray-500">Events Organized</div>
                <a href="{{ route('blood_bank.events.index') }}" class="text-xs text-blue-600 hover:underline font-medium mt-0.5 inline-block">Manage →</a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#f0fdf4;">
                <svg class="w-7 h-7" style="color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-3xl font-black text-gray-800">{{ $fulfilledRequests }}</div>
                <div class="text-sm text-gray-500">Requests Fulfilled</div>
                <span class="text-xs text-green-600 font-medium mt-0.5 inline-block">Total lifetime ✓</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#fdf2f8;">
                <svg class="w-7 h-7" style="color:#be185d;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <div>
                <div class="text-3xl font-black text-gray-800">
                    {{ $avgRating > 0 ? $avgRating : '—' }}
                    @if($avgRating > 0)<span class="text-yellow-400 text-2xl">★</span>@endif
                </div>
                <div class="text-sm text-gray-500">Avg Rating</div>
                <a href="{{ route('blood_bank.ratings.index') }}" class="text-xs text-pink-600 hover:underline font-medium mt-0.5 inline-block">
                    {{ $totalRatings }} review{{ $totalRatings !== 1 ? 's' : '' }} →
                </a>
            </div>
        </div>

    </div>

    @endif
</x-app-layout>