<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-800">Admin Control Center</h2>
            <p class="text-sm text-gray-400 mt-0.5">BloodLink System Overview</p>
        </div>
    </x-slot>

    <style>
        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.1); }
        .quick-card { transition: transform .2s, box-shadow .2s; }
        .quick-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.09); }
    </style>

    {{-- ── Hero Banner ── --}}
    <div class="rounded-2xl mb-6 overflow-hidden relative"
         style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 40%, #334155 75%, #475569 100%); min-height:150px;">

        {{-- Decorative blobs --}}
        <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.04);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;bottom:-50px;right:120px;width:130px;height:130px;background:rgba(255,255,255,.03);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;top:10px;left:40%;width:80px;height:80px;background:rgba(255,255,255,.02);border-radius:50%;pointer-events:none;"></div>

        {{-- Shield watermark --}}
        <div style="position:absolute;right:28px;top:50%;transform:translateY(-50%);opacity:0.05;pointer-events:none;">
            <svg style="width:130px;height:130px;fill:white;" viewBox="0 0 24 24">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 19.93V3.13l7 3.11v4.76c0 4.64-3.13 8.92-7 10.03z"/>
            </svg>
        </div>

        <div class="relative flex items-center justify-between" style="padding: 28px 28px 28px 48px;">
            <div>
                {{-- Admin Badge --}}
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-3 text-xs font-bold tracking-widest uppercase"
                     style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);backdrop-filter:blur(4px);">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                    </svg>
                    System Administrator
                </div>

                <h1 class="text-white font-black leading-tight" style="font-size:28px;">
                    Welcome, {{ auth()->user()->name }}
                </h1>

                <p class="text-sm mt-2 flex items-center gap-1.5" style="color:rgba(255,255,255,0.75);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ auth()->user()->email }}
                </p>

                <p class="text-xs mt-2 flex items-center gap-1" style="color:rgba(255,255,255,0.45);">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    System Status: All services operational
                </p>
            </div>

            {{-- Right: Total Users/Banks --}}
            <div class="text-right hidden md:flex flex-col items-end">
                <div class="text-xs uppercase tracking-widest mb-1 font-medium" style="color:rgba(255,255,255,0.6);">Network Size</div>
                <div class="text-white font-black" style="font-size:72px; line-height:1; text-shadow:0 4px 20px rgba(0,0,0,0.2);">{{ $totalBanks + $totalDonors }}</div>
                <div class="text-xs mt-1" style="color:rgba(255,255,255,0.6);">total registered accounts</div>
                @if($pendingBanks > 0)
                    <div class="mt-2 flex items-center gap-1 text-xs font-semibold shadow-lg"
                         style="background:#f59e0b;color:white;padding:4px 10px;border-radius:20px;">
                        ⚠️ {{ $pendingBanks }} pending approvals
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        
        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fef2f2;">
                    <svg class="w-5 h-5" style="color:#dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fef2f2;color:#dc2626;">Banks</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $totalBanks }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Total Blood Banks</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#eff6ff;">
                    <svg class="w-5 h-5" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#eff6ff;color:#2563eb;">Users</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $totalDonors }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Registered Users</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                    <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                @if($pendingBanks > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full font-bold" style="background:#d97706;color:white;">{{ $pendingBanks }} Pending</span>
                @else
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fffbeb;color:#d97706;">Clear</span>
                @endif
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $pendingBanks }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Pending Verifications</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#f0fdf4;">
                    <svg class="w-5 h-5" style="color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#f0fdf4;color:#16a34a;">Active</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $activeRequests }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Active Requests</div>
        </div>

    </div>

    {{-- ── Quick Management Grid ── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-5 flex items-center gap-2">
            <span style="width:6px;height:20px;background:#334155;border-radius:3px;display:inline-block;"></span>
            Management Console
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            
            <a href="{{ route('admin.blood_banks.index') }}" class="quick-card flex flex-col items-center gap-3 p-5 rounded-2xl border-2 text-center relative"
               style="background:#fef2f2;border-color:#fecaca;">
                @if($pendingBanks > 0)
                    <div class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-lg border-2 border-white">
                        {{ $pendingBanks }}
                    </div>
                @endif
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#dc2626;">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                </div>
                <div>
                    <div class="font-bold text-gray-800">Blood Banks</div>
                    <div class="text-xs text-gray-500 mt-0.5" style="color:#dc2626;">Verify & Manage</div>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="quick-card flex flex-col items-center gap-3 p-5 rounded-2xl border-2 text-center"
               style="background:#f5f3ff;border-color:#ddd6fe;">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#7c3aed;">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                </div>
                <div>
                    <div class="font-bold text-gray-800">Users & Donors</div>
                    <div class="text-xs text-gray-500 mt-0.5" style="color:#7c3aed;">Account Controls</div>
                </div>
            </a>

            <a href="{{ route('admin.requests.index') }}" class="quick-card flex flex-col items-center gap-3 p-5 rounded-2xl border-2 text-center"
               style="background:#f0fdf4;border-color:#bbf7d0;">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#16a34a;">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <div class="font-bold text-gray-800">System Requests</div>
                    <div class="text-xs text-gray-500 mt-0.5" style="color:#16a34a;">Monitor Activity</div>
                </div>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="quick-card flex flex-col items-center gap-3 p-5 rounded-2xl border-2 text-center"
               style="background:#fffbeb;border-color:#fde68a;">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#d97706;">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div>
                    <div class="font-bold text-gray-800">Global Reports</div>
                    <div class="text-xs text-gray-500 mt-0.5" style="color:#d97706;">Data & Analytics</div>
                </div>
            </a>
            
        </div>
    </div>

</x-app-layout>