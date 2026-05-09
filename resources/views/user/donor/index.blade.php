<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Donor Hub</h1>
            <p class="text-sm text-gray-500 mt-0.5">Register as donor, track eligibility, and manage your contributions.</p>
        </div>
    </x-slot>

    <style>
        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.1); }
    </style>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 text-sm font-medium">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2 text-sm font-medium">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ── Hero Banner ── --}}
    <div class="rounded-2xl mb-6 overflow-hidden relative"
         style="background: linear-gradient(135deg, #be185d 0%, #e11d48 40%, #f43f5e 75%, #fb7185 100%); min-height:150px;">
        
        {{-- Decorative elements --}}
        <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(255,255,255,.08);border-radius:50%;pointer-events:none;"></div>
        <div style="position:absolute;bottom:-50px;right:100px;width:130px;height:130px;background:rgba(255,255,255,.05);border-radius:50%;pointer-events:none;"></div>

        {{-- Huge Heart Background icon --}}
        <div style="position:absolute;right:30px;top:50%;transform:translateY(-50%);opacity:0.08;pointer-events:none;">
            <svg style="width:140px;height:140px;fill:white;" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
        </div>

        <div class="relative flex items-center justify-between" style="padding: 28px 28px 28px 48px;">
            <div>
                @if($user->is_donor)
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-3 text-xs font-bold tracking-widest uppercase"
                         style="background:rgba(255,255,255,0.2);color:rgba(255,255,255,0.95);backdrop-filter:blur(4px);">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L3 7l1.45 6.2C5.83 18.52 8.65 21.5 12 22c3.35-.5 6.17-3.48 7.55-8.8L21 7l-9-5z"/>
                        </svg>
                        Registered Blood Donor
                    </div>
                @else
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full mb-3 text-xs font-bold tracking-widest uppercase"
                         style="background:rgba(0,0,0,0.2);color:rgba(255,255,255,0.9);backdrop-filter:blur(4px);">
                        Not Registered
                    </div>
                @endif

                <h1 class="text-white font-black leading-tight" style="font-size:28px;">
                    {{ auth()->user()->name }}
                </h1>

                <p class="text-sm mt-2 flex items-center gap-1.5" style="color:rgba(255,255,255,0.85);">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ auth()->user()->email }}
                </p>

                <p class="text-xs mt-2 flex items-center gap-1" style="color:rgba(255,255,255,0.6);">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Member since {{ auth()->user()->created_at->format('M Y') }}
                </p>
            </div>

            {{-- Right: Donor Points --}}
            <div class="text-right hidden md:flex flex-col items-end">
                <div class="text-xs uppercase tracking-widest mb-1 font-medium" style="color:rgba(255,255,255,0.7);">Total Points</div>
                <div class="text-white font-black" style="font-size:72px; line-height:1; text-shadow:0 4px 20px rgba(0,0,0,0.2);">{{ $user->donor_points }}</div>
                <div class="text-xs mt-1" style="color:rgba(255,255,255,0.7);">impact score</div>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-gray-400 mb-1">Total Donations</div>
                <div class="text-3xl font-black text-gray-800">{{ $user->total_donations }}</div>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#fef2f2;">
                <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-gray-400 mb-1">Badges Earned</div>
                <div class="text-3xl font-black text-gray-800">{{ count($badges) }}</div>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background:#fffbeb;">
                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            </div>
        </div>

        <div class="stat-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-gray-400 mb-1">Donor Status</div>
                <div class="text-xl font-black {{ $isEligible ? 'text-green-600' : 'text-orange-500' }}">
                    {{ $isEligible ? 'Eligible to Donate' : 'Cooldown Active' }}
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $isEligible ? 'bg-green-50' : 'bg-orange-50' }}">
                <svg class="w-6 h-6 {{ $isEligible ? 'text-green-500' : 'text-orange-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>
    </div>

    {{-- ── Main Actions & Status ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Eligibility & Registration --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden">
            <h3 class="font-bold text-gray-800 flex items-center gap-2 mb-5">
                <span style="width:6px;height:20px;background:#10b981;border-radius:3px;display:inline-block;"></span>
                Eligibility Details
            </h3>

            @if(!$user->is_donor)
                <div class="bg-blue-50 border border-blue-100 p-5 rounded-xl mb-4 text-sm text-blue-800">
                    You are not registered as a blood donor yet. By registering, you can track your donations, earn badges, and download your official certificate.
                </div>
                <form method="POST" action="{{ route('user.donor.register') }}">
                    @csrf
                    <button class="w-full py-3 bg-red-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-red-700 transition-colors">
                        Register as Blood Donor Now
                    </button>
                </form>
            @else
                <div class="mb-5">
                    @if($isEligible)
                        <div class="flex items-center gap-3 p-4 rounded-xl" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-green-100 text-green-600 text-xl">✓</div>
                            <div>
                                <div class="font-bold text-green-800">You are eligible to donate!</div>
                                <div class="text-xs text-green-600 mt-0.5">Your cooldown period is over.</div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3 p-4 rounded-xl" style="background:#fff7ed; border:1px solid #fed7aa;">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-orange-100 text-orange-500 text-xl">⏳</div>
                            <div>
                                <div class="font-bold text-orange-800">You are in a cooldown period</div>
                                <div class="text-xs text-orange-600 mt-0.5">Next eligible date: <span class="font-bold">{{ $nextEligibleDate->format('d M Y') }}</span></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <span class="text-sm text-gray-500 font-medium">Last donation recorded</span>
                    <span class="text-sm font-bold text-gray-800">
                        {{ $user->last_donation_at ? $user->last_donation_at->format('d M Y') : 'No records yet' }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Record Actions --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 flex items-center gap-2 mb-5">
                <span style="width:6px;height:20px;background:#ef4444;border-radius:3px;display:inline-block;"></span>
                Manage Donations
            </h3>

            <form method="POST" action="{{ route('user.donor.record') }}" class="mb-5 bg-gray-50 p-5 rounded-xl border border-gray-100">
                @csrf
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Record New Donation</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="date" name="donation_date" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}"
                        class="flex-1 border border-gray-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none">
                    <button class="px-5 py-2.5 bg-gray-800 text-white rounded-xl text-sm font-bold hover:bg-black transition-colors whitespace-nowrap">
                        Record (+100 pts)
                    </button>
                </div>
                @error('donation_date')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </form>

            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Official Documents</label>
            <a href="{{ route('user.donor.card') }}"
               class="flex items-center justify-center gap-2 w-full py-3 rounded-xl text-sm font-bold transition-colors border-2"
               style="color:#be185d; border-color:#fbcfe8; background:#fdf2f8;"
               onmouseover="this.style.background='#fce7f3'" onmouseout="this.style.background='#fdf2f8'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download Donor Certificate
            </a>
        </div>
    </div>

    {{-- ── Badges & Leaderboard ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- Badges --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 flex items-center gap-2 mb-5">
                <span style="width:6px;height:20px;background:#f59e0b;border-radius:3px;display:inline-block;"></span>
                My Achievements
            </h3>
            
            @if(count($badges) > 0)
                <div class="flex flex-wrap gap-3">
                    @foreach($badges as $badge)
                        @php
                            $colors = match($badge['color']) {
                                'green' => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#16a34a', 'icon' => '🌱'],
                                'yellow' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'text' => '#d97706', 'icon' => '🏆'],
                                'purple' => ['bg' => '#faf5ff', 'border' => '#e9d5ff', 'text' => '#9333ea', 'icon' => '⭐'],
                                default => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'text' => '#2563eb', 'icon' => '🏅'],
                            };
                        @endphp
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-2 font-bold text-sm"
                             style="background:{{ $colors['bg'] }}; border-color:{{ $colors['border'] }}; color:{{ $colors['text'] }};">
                            <span>{{ $colors['icon'] }}</span>
                            {{ $badge['label'] }}
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6">
                    <div class="text-4xl mb-3 opacity-50">🏅</div>
                    <p class="text-sm font-medium text-gray-500">No badges earned yet.</p>
                    <p class="text-xs text-gray-400 mt-1">Record your first donation to unlock!</p>
                </div>
            @endif
        </div>

        {{-- Leaderboard --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 flex items-center gap-2 mb-5">
                <span style="width:6px;height:20px;background:#8b5cf6;border-radius:3px;display:inline-block;"></span>
                Top Donors Leaderboard
            </h3>

            <div class="space-y-3">
                @forelse($leaderboard as $index => $donor)
                    <div class="flex items-center justify-between p-3 rounded-xl border-2 transition-colors"
                         style="{{ $donor->id === $user->id ? 'background:#fef2f2; border-color:#fecaca;' : 'background:#fafafa; border-color:#f4f4f5;' }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-sm"
                                 style="background:{{ $index == 0 ? '#fbbf24' : ($index == 1 ? '#9ca3af' : ($index == 2 ? '#b45309' : '#e5e7eb')) }};
                                        color:{{ $index <= 2 ? 'white' : '#6b7280' }}; shadow-sm">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                                    {{ $donor->name }}
                                    @if($donor->id === $user->id)
                                        <span class="px-2 py-0.5 rounded text-[10px] uppercase font-black tracking-wide" style="background:#dc2626;color:white;">You</span>
                                    @endif
                                </div>
                                <div class="text-xs font-medium text-gray-500">{{ $donor->total_donations }} donation{{ $donor->total_donations != 1 ? 's' : '' }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-black" style="color:#be185d;">
                            {{ $donor->donor_points }} pts
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center text-gray-500 py-4 font-medium">No donors in leaderboard yet.</p>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
