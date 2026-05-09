<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">🤝 Inter-Bank Transfers</h1>
            <p class="text-sm text-gray-500 mt-0.5">Request blood stock from other blood banks</p>
        </div>
    </x-slot>

    <x-slot name="headerRight">
        <button onclick="document.getElementById('newTransferModal').classList.remove('hidden')"
            class="flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-red-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Transfer Request
        </button>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ── Incoming Requests ── --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <span class="w-7 h-7 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-sm">📥</span>
                Incoming Requests
                @if($incoming->where('status','pending')->count())
                    <span class="ml-1 px-2 py-0.5 bg-red-600 text-white text-xs rounded-full">{{ $incoming->where('status','pending')->count() }} new</span>
                @endif
            </h2>

            <div class="space-y-3">
                @forelse($incoming as $transfer)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $transfer->fromBank->name }}</div>
                            <div class="text-sm text-gray-500">{{ $transfer->fromBank->address }}</div>
                        </div>
                        <div class="text-center flex-shrink-0">
                            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                                <span class="font-bold text-red-600 text-sm">{{ $transfer->blood_group }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $transfer->units_requested }} units</div>
                        </div>
                    </div>

                    @if($transfer->message)
                        <div class="text-sm text-gray-600 bg-gray-50 rounded-lg p-2 mb-3 italic">
                            "{{ $transfer->message }}"
                        </div>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">{{ $transfer->created_at->diffForHumans() }}</span>

                        @if($transfer->status === 'pending')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('blood_bank.transfers.accept', $transfer->id) }}" class="flex items-center gap-1">
                                    @csrf
                                    <input type="number" name="units_sent" min="1" max="{{ $transfer->units_requested }}"
                                        value="{{ $transfer->units_requested }}"
                                        class="w-20 border border-gray-200 rounded-lg px-2 py-1 text-sm text-center" placeholder="Units">
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-medium hover:bg-green-700 transition-colors">
                                        Accept
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('blood_bank.transfers.decline', $transfer->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-200 transition-colors">
                                        Decline
                                    </button>
                                </form>
                            </div>
                        @else
                            @php
                                $statusClasses = [
                                    'accepted' => 'bg-green-50 text-green-700 border-green-200',
                                    'declined' => 'bg-gray-50 text-gray-500 border-gray-200',
                                ];
                                $statusLabels = [
                                    'accepted' => '✓ Accepted (' . $transfer->units_sent . ' units sent)',
                                    'declined' => '✗ Declined',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-lg text-xs font-medium border {{ $statusClasses[$transfer->status] ?? 'bg-gray-50 text-gray-500' }}">
                                {{ $statusLabels[$transfer->status] ?? ucfirst($transfer->status) }}
                            </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                    <div class="text-4xl mb-2">📭</div>
                    <div class="text-gray-500 text-sm">No incoming transfer requests</div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- ── Outgoing Requests ── --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center text-sm">📤</span>
                My Transfer Requests
            </h2>

            <div class="space-y-3">
                @forelse($outgoing as $transfer)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <div class="font-semibold text-gray-800">→ {{ $transfer->toBank->name }}</div>
                            <div class="text-sm text-gray-500">{{ $transfer->toBank->address }}</div>
                        </div>
                        <div class="text-center flex-shrink-0">
                            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                                <span class="font-bold text-orange-600 text-sm">{{ $transfer->blood_group }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $transfer->units_requested }} units</div>
                        </div>
                    </div>

                    @if($transfer->message)
                        <div class="text-sm text-gray-600 bg-gray-50 rounded-lg p-2 mb-3 italic">
                            "{{ $transfer->message }}"
                        </div>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-400">{{ $transfer->created_at->diffForHumans() }}</span>

                        @if($transfer->status === 'pending')
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg text-xs font-medium">⏳ Pending</span>
                                <form method="POST" action="{{ route('blood_bank.transfers.cancel', $transfer->id) }}">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs hover:bg-red-100 transition-colors">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        @elseif($transfer->status === 'accepted')
                            <span class="px-3 py-1 bg-green-50 text-green-700 border border-green-200 rounded-lg text-xs font-medium">
                                ✓ Accepted — {{ $transfer->units_sent }} units coming
                            </span>
                        @else
                            <span class="px-3 py-1 bg-gray-50 text-gray-500 border border-gray-200 rounded-lg text-xs font-medium">
                                ✗ {{ ucfirst($transfer->status) }}
                            </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                    <div class="text-4xl mb-2">📤</div>
                    <div class="text-gray-500 text-sm">You haven't made any transfer requests yet</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── New Transfer Modal ── --}}
    <div id="newTransferModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,0.55);backdrop-filter:blur(3px);"
         onclick="if(event.target===this) this.classList.add('hidden')">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden">

            {{-- Colored header --}}
            <div class="px-5 py-4 flex items-center justify-between"
                 style="background:linear-gradient(135deg,#7f1d1d,#dc2626);">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:rgba(255,255,255,0.15);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Request Blood Stock</h3>
                        <p class="text-white/60 text-xs">Inter-bank transfer request</p>
                    </div>
                </div>
                <button onclick="document.getElementById('newTransferModal').classList.add('hidden')"
                    class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                    style="background:rgba(255,255,255,0.15);" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('blood_bank.transfers.store') }}" class="p-5 space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Request From <span class="text-red-500">*</span></label>
                    <select name="to_bank_id" required
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none">
                        <option value="">Select a blood bank...</option>
                        @foreach($otherBanks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                        @endforeach
                    </select>
                    @if($otherBanks->isEmpty())
                        <p class="text-xs text-gray-400 mt-1">No other verified blood banks available.</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Blood Group <span class="text-red-500">*</span></label>
                        <select name="blood_group" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none">
                            <option value="">Select...</option>
                            @foreach($groups as $group)
                                <option value="{{ $group }}">{{ $group }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Units Needed <span class="text-red-500">*</span></label>
                        <input type="number" name="units_requested" min="1" max="9999" required placeholder="e.g. 5"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Message <span class="font-normal text-gray-400">(optional)</span></label>
                    <textarea name="message" rows="2" maxlength="500"
                        placeholder="e.g. O- khatam ho gaya, emergency hai..."
                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none resize-none"></textarea>
                </div>

                <button type="submit"
                    class="w-full py-2.5 rounded-xl text-sm font-bold text-white flex items-center justify-center gap-2 transition-all"
                    style="background:linear-gradient(135deg,#dc2626,#b91c1c);"
                    onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Send Transfer Request
                </button>
            </form>
        </div>
    </div>
</x-app-layout>

