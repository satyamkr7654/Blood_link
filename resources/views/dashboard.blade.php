<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-800">My Dashboard</h2>
            <p class="text-sm text-gray-400 mt-0.5">BloodLink — Your blood management portal</p>
        </div>
    </x-slot>

    <style>
        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.1); }
        .quick-card { transition: transform .2s, box-shadow .2s; }
        .quick-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.09); }
    </style>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Hero Banner ── --}}
    <div class="rounded-2xl mb-6 overflow-hidden relative"
         style="background: linear-gradient(135deg, #1e1b4b 0%, #4c1d95 40%, #7c3aed 75%, #a855f7 100%); min-height:150px;">

        {{-- Decorative blobs --}}
        <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.06);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;bottom:-50px;right:120px;width:130px;height:130px;background:rgba(255,255,255,.04);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;top:10px;left:40%;width:80px;height:80px;background:rgba(255,255,255,.04);border-radius:50%;pointer-events:none;"></div>

        {{-- Heart watermark --}}
        <div style="position:absolute;right:28px;top:50%;transform:translateY(-50%);opacity:0.07;pointer-events:none;">
            <svg style="width:130px;height:130px;fill:white;" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
        </div>

        <div class="relative flex items-center justify-between" style="padding: 28px 28px 28px 48px;">
            <div>
                {{-- Greeting pill --}}
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-3 text-xs font-semibold"
                     style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);backdrop-filter:blur(4px);">
                    👋 Welcome back
                </div>

                <h1 class="text-white font-black leading-tight" style="font-size:28px;">
                    {{ auth()->user()->name }}
                </h1>

                {{-- Email + Blood Group --}}
                <p class="text-sm mt-2 flex items-center gap-1.5" style="color:rgba(255,255,255,0.75);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ auth()->user()->email }}
                    @if(auth()->user()->blood_group)
                        <span class="ml-2 px-2 py-0.5 rounded-full text-xs font-bold"
                              style="background:rgba(239,68,68,0.35);color:#fca5a5;">
                            🩸 {{ auth()->user()->blood_group }}
                        </span>
                    @endif
                </p>

                {{-- Member Since --}}
                <p class="text-xs mt-2 flex items-center gap-1" style="color:rgba(255,255,255,0.45);">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Member since {{ auth()->user()->created_at->format('d M Y') }}
                </p>
            </div>

            {{-- Right: Total requests big number --}}
            <div class="text-right hidden md:flex flex-col items-end">
                <div class="text-white/50 text-xs uppercase tracking-widest mb-1 font-medium">Total Requests</div>
                <div class="text-white font-black" style="font-size:72px; line-height:1; text-shadow:0 4px 20px rgba(0,0,0,0.2);">{{ $totalRequests }}</div>
                <div class="text-white/50 text-xs mt-1">lifetime requests</div>
                @if($pendingRequests > 0)
                    <div class="mt-2 flex items-center gap-1 text-xs font-semibold"
                         style="background:rgba(0,0,0,0.2);color:#fde68a;padding:4px 10px;border-radius:20px;">
                        ⏳ {{ $pendingRequests }} pending
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-3 gap-4 mb-6">

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#faf5ff;">
                    <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#faf5ff;color:#7c3aed;">All</span>
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $totalRequests }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Total Requests</div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                    <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                @if($pendingRequests > 0)
                    <span class="text-xs px-2 py-0.5 rounded-full font-bold" style="background:#d97706;color:white;">{{ $pendingRequests }}</span>
                @else
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#fffbeb;color:#d97706;">Active</span>
                @endif
            </div>
            <div class="text-3xl font-black text-gray-800">{{ $pendingRequests }}</div>
            <div class="text-sm text-gray-400 mt-0.5">Pending</div>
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
            <div class="text-sm text-gray-400 mt-0.5">Fulfilled</div>
        </div>

    </div>

    {{-- ── Middle: Quick Actions + Recent Requests ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span style="width:6px;height:20px;background:#7c3aed;border-radius:3px;display:inline-block;"></span>
                Quick Actions
            </h3>

            <div class="space-y-3">
                {{-- Search Blood --}}
                <a href="{{ route('user.search') }}"
                   class="quick-card flex items-center gap-4 p-4 rounded-xl border-2 group"
                   style="background:#fef2f2;border-color:#fecaca;">
                    <div style="width:40px;height:40px;background:#dc2626;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:20px;height:20px;" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800">Search Blood</div>
                        <div class="text-xs text-gray-500">Find blood in your area</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- New Request --}}
                <a href="{{ route('user.requests.create') }}"
                   class="quick-card flex items-center gap-4 p-4 rounded-xl border-2 group"
                   style="background:#f5f3ff;border-color:#ddd6fe;">
                    <div style="width:40px;height:40px;background:#7c3aed;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:20px;height:20px;" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800">Create New Request</div>
                        <div class="text-xs text-gray-500">Emergency or planned request</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- Donor Hub --}}
                <a href="{{ route('user.donor.index') }}"
                   class="quick-card flex items-center gap-4 p-4 rounded-xl border-2 group"
                   style="background:#f0fdf4;border-color:#bbf7d0;">
                    <div style="width:40px;height:40px;background:#16a34a;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:20px;height:20px;fill:white;" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-gray-800">Donor Hub</div>
                        <div class="text-xs text-gray-500">Register and manage donor card</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Recent Requests --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span style="width:6px;height:20px;background:#dc2626;border-radius:3px;display:inline-block;"></span>
                    Recent Requests
                </h3>
                <a href="{{ route('user.requests.index') }}"
                   class="text-xs font-medium px-3 py-1.5 rounded-lg transition-colors"
                   style="background:#fef2f2;color:#dc2626;">
                    View all →
                </a>
            </div>

            @forelse($recentRequests as $req)
            <div class="flex items-center gap-3 py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:{{ $req->urgency_level == 'emergency' ? '#fef2f2' : ($req->urgency_level == 'urgent' ? '#fffbeb' : '#eff6ff') }};">
                    <span class="font-black text-xs"
                          style="color:{{ $req->urgency_level == 'emergency' ? '#dc2626' : ($req->urgency_level == 'urgent' ? '#d97706' : '#2563eb') }};">
                        {{ $req->required_group }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-800">{{ $req->required_group }} Blood</div>
                    <div class="text-xs text-gray-400">{{ $req->created_at->diffForHumans() }}</div>
                </div>
                @if($req->status == 'pending')
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold" style="background:#fffbeb;color:#d97706;">⏳ Pending</span>
                @elseif($req->status == 'fulfilled')
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold" style="background:#f0fdf4;color:#16a34a;">✓ Done</span>
                @else
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold" style="background:#f9fafb;color:#6b7280;">Cancelled</span>
                @endif
            </div>
            @empty
            <div class="flex flex-col items-center py-8 text-center">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-3" style="background:#faf5ff;">
                    <svg class="w-7 h-7" style="color:#a78bfa;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="text-sm font-medium text-gray-500">No requests yet</div>
                <a href="{{ route('user.requests.create') }}"
                   class="inline-block mt-3 text-xs font-semibold px-4 py-2 rounded-xl transition-colors"
                   style="background:#dc2626;color:white;">
                    Create first request →
                </a>
            </div>
            @endforelse
        </div>

    </div>

    {{-- ── Profile Card ── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <span style="width:6px;height:20px;background:#16a34a;border-radius:3px;display:inline-block;"></span>
                My Profile
            </h3>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors"
               style="background:#f0fdf4;color:#16a34a;">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Profile
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-xl p-4" style="background:#faf5ff;">
                <div class="text-xs uppercase tracking-wider font-semibold mb-2" style="color:#a78bfa;">Name</div>
                <div class="font-bold text-gray-800">{{ auth()->user()->name }}</div>
            </div>
            <div class="rounded-xl p-4" style="background:#f0fdf4;">
                <div class="text-xs uppercase tracking-wider font-semibold mb-2" style="color:#4ade80;">Email</div>
                <div class="font-bold text-gray-800 truncate text-sm">{{ auth()->user()->email }}</div>
            </div>
            <div class="rounded-xl p-4" style="background:#fef2f2;">
                <div class="text-xs uppercase tracking-wider font-semibold mb-2" style="color:#f87171;">Blood Group</div>
                @if(auth()->user()->blood_group)
                    <span class="inline-block px-3 py-1 rounded-full font-black text-sm" style="background:#dc2626;color:white;">
                        {{ auth()->user()->blood_group }}
                    </span>
                @else
                    <span class="text-gray-400 text-sm font-medium">Not set</span>
                @endif
            </div>
            <div class="rounded-xl p-4" style="background:#fffbeb;">
                <div class="text-xs uppercase tracking-wider font-semibold mb-2" style="color:#fbbf24;">Member Since</div>
                <div class="font-bold text-gray-800">{{ auth()->user()->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>

</x-app-layout>