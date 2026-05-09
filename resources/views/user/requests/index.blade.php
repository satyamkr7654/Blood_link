<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Blood Requests</h1>
            <p class="text-sm text-gray-500 mt-0.5">Track the status of all your requests</p>
        </div>
    </x-slot>

    <x-slot name="headerRight">
        <a href="{{ route('user.requests.create') }}"
           class="flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-red-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Request
        </a>
    </x-slot>

    <style>
        /* ── Pure CSS interactive star rating ── */
        .star-rating        { display:flex; flex-direction:row-reverse; gap:4px; justify-content:flex-start; }
        .star-rating input  { display:none; }
        .star-rating label  { cursor:pointer; font-size:32px; color:#d1d5db; line-height:1; transition:color .12s, transform .12s; }

        /* Hover: highlight this star and all stars before it (row-reverse trick) */
        .star-rating label:hover,
        .star-rating label:hover ~ label { color:#fbbf24; transform:scale(1.2); }

        /* Selected: keep stars colored after click */
        .star-rating input:checked ~ label { color:#f59e0b; }

        /* details arrow hide */
        details > summary { list-style:none; }
        details > summary::-webkit-details-marker { display:none; }
    </style>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($requests as $req)

        {{-- ── Card (NO overflow-hidden so details can expand) ── --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

            {{-- Main row --}}
            <div class="p-6 flex items-center gap-6">

                {{-- Blood Group Badge --}}
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0
                    {{ $req->urgency_level == 'emergency' ? 'bg-red-100' : ($req->urgency_level == 'urgent' ? 'bg-yellow-100' : 'bg-blue-100') }}">
                    <span class="font-bold text-lg
                        {{ $req->urgency_level == 'emergency' ? 'text-red-600' : ($req->urgency_level == 'urgent' ? 'text-yellow-600' : 'text-blue-600') }}">
                        {{ $req->required_group }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="font-semibold text-gray-800">{{ $req->required_group }} Blood Required</span>
                        @if($req->urgency_level == 'emergency')
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">🚨 Emergency</span>
                        @elseif($req->urgency_level == 'urgent')
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">⚠️ Urgent</span>
                        @else
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">📅 Planned</span>
                        @endif
                    </div>
                    @if($req->notes)
                        <div class="text-sm text-gray-500">{{ $req->notes }}</div>
                    @endif
                    <div class="text-xs text-gray-400 mt-1">{{ $req->created_at->format('d M Y, h:i A') }}</div>
                </div>

                {{-- Status --}}
                <div class="flex flex-col items-end gap-1 flex-shrink-0">
                    @if($req->status == 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">⏳ Pending</span>
                        <form method="POST" action="{{ route('user.requests.cancel', $req->id) }}">
                            @csrf
                            <button type="submit" class="mt-1 px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
                                Cancel
                            </button>
                        </form>

                    @elseif($req->status == 'fulfilled')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">✓ Fulfilled</span>
                        @if($req->bloodBank)
                            <span class="text-xs text-gray-500">By: <strong class="text-gray-800">{{ $req->bloodBank->name }}</strong></span>
                            @if($req->bloodBank->contact)
                                <span class="text-xs text-gray-400">📞 {{ $req->bloodBank->contact }}</span>
                            @endif

                            @php
                                $existingRating = \App\Models\BloodBankRating::where('blood_bank_id', $req->blood_bank_id)
                                    ->where('user_id', auth()->id())->first();
                            @endphp

                            @if($existingRating)
                                {{-- Already rated — show static stars --}}
                                <div class="flex items-center gap-0.5 mt-1">
                                    @for($s = 1; $s <= 5; $s++)
                                        <span style="font-size:16px; color:{{ $s <= $existingRating->rating ? '#f59e0b' : '#e5e7eb' }};">★</span>
                                    @endfor
                                    <span class="text-xs text-gray-400 ml-1">Rated</span>
                                </div>
                            @else
                                {{-- Not rated — trigger label that opens the panel below --}}
                                <label for="rateToggle{{ $req->id }}"
                                    class="mt-1 inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors shadow-sm select-none">
                                    ⭐ Rate Blood Bank
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </label>
                            @endif
                        @endif

                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">Cancelled</span>
                    @endif
                </div>
            </div>

            {{-- ── Rating Panel (expands BELOW the row, inside the card) ── --}}
            @if($req->status == 'fulfilled' && $req->bloodBank)
                @php
                    $alreadyRated = \App\Models\BloodBankRating::where('blood_bank_id', $req->blood_bank_id)
                        ->where('user_id', auth()->id())->exists();
                @endphp
                @if(!$alreadyRated)
                    {{-- Hidden checkbox that controls panel visibility --}}
                    <input type="checkbox" id="rateToggle{{ $req->id }}" class="hidden" style="display:none;">

                    {{-- Panel — shown when checkbox is checked --}}
                    <div class="rate-panel-{{ $req->id }} border-t border-gray-100 px-6 py-5" style="display:none;">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                                <span style="font-size:16px;">⭐</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Rate {{ $req->bloodBank->name }}</p>
                                <p class="text-xs text-gray-400">Your feedback helps others</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('user.rate_bank', $req->blood_bank_id) }}">
                            @csrf
                            {{-- Star Rating (pure CSS RTL trick) --}}
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                                    Select Rating <span class="text-red-500">*</span>
                                </p>
                                <div class="star-rating">
                                    @for($s = 5; $s >= 1; $s--)
                                        <input type="radio" name="rating" id="star{{ $req->id }}_{{ $s }}" value="{{ $s }}" required>
                                        <label for="star{{ $req->id }}_{{ $s }}" title="{{ $s }} star{{ $s > 1 ? 's' : '' }}">★</label>
                                    @endfor
                                </div>
                                <div class="flex justify-between text-xs text-gray-400 mt-1" style="max-width:200px;">
                                    <span>Poor</span><span>Excellent</span>
                                </div>
                            </div>

                            {{-- Review --}}
                            <div class="mb-4">
                                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-2">
                                    Review <span class="font-normal text-gray-400">(optional)</span>
                                </label>
                                <textarea name="review" rows="2" maxlength="500"
                                    placeholder="Share your experience..."
                                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none resize-none"></textarea>
                            </div>

                            {{-- Buttons --}}
                            <div class="flex items-center gap-3">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold transition-colors shadow-sm">
                                    ⭐ Submit Rating
                                </button>
                                <label for="rateToggle{{ $req->id }}"
                                    class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-sm font-medium cursor-pointer transition-colors">
                                    Cancel
                                </label>
                            </div>
                        </form>
                    </div>

                    {{-- Toggle script (minimal inline JS — just toggles display) --}}
                    <script>
                    (function() {
                        var cb = document.getElementById('rateToggle{{ $req->id }}');
                        var panel = document.querySelector('.rate-panel-{{ $req->id }}');
                        if (cb && panel) {
                            cb.addEventListener('change', function() {
                                panel.style.display = this.checked ? 'block' : 'none';
                            });
                        }
                    })();
                    </script>
                @endif
            @endif

        </div>{{-- end card --}}

        @empty
        <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div class="text-gray-500 font-medium">No requests yet</div>
            <a href="{{ route('user.requests.create') }}" class="inline-block mt-3 text-red-600 text-sm font-medium hover:underline">
                Create your first request →
            </a>
        </div>
        @endforelse
    </div>
</x-app-layout>