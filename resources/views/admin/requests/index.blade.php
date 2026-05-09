<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Blood Requests Management</h1>
        <p class="text-sm text-gray-500 mt-0.5">Manage all blood requests</p>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center">
            <div class="text-3xl font-bold text-gray-800">{{ $total }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Requests</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-yellow-100 text-center">
            <div class="text-3xl font-bold text-yellow-600">{{ $pending }}</div>
            <div class="text-sm text-gray-500 mt-1">Pending</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-green-100 text-center">
            <div class="text-3xl font-bold text-green-600">{{ $fulfilled }}</div>
            <div class="text-sm text-gray-500 mt-1">Fulfilled</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 text-center">
            <div class="text-3xl font-bold text-gray-400">{{ $cancelled }}</div>
            <div class="text-sm text-gray-500 mt-1">Cancelled</div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex gap-2 mb-4">
        <button onclick="filterRequests('all')"
            id="tab-all"
            class="px-4 py-2 rounded-xl text-sm font-medium bg-gray-800 text-white transition-all">
            All
        </button>
        <button onclick="filterRequests('pending')"
            id="tab-pending"
            class="px-4 py-2 rounded-xl text-sm font-medium bg-white text-gray-600 border border-gray-200 transition-all">
            Pending
        </button>
        <button onclick="filterRequests('fulfilled')"
            id="tab-fulfilled"
            class="px-4 py-2 rounded-xl text-sm font-medium bg-white text-gray-600 border border-gray-200 transition-all">
            Fulfilled
        </button>
        <button onclick="filterRequests('cancelled')"
            id="tab-cancelled"
            class="px-4 py-2 rounded-xl text-sm font-medium bg-white text-gray-600 border border-gray-200 transition-all">
            Cancelled
        </button>
    </div>

    {{-- Requests List --}}
    <div class="space-y-3" id="requests-container">
        @forelse($requests as $req)
        <div class="request-item bg-white rounded-2xl p-5 shadow-sm border border-gray-100"
             data-status="{{ $req->status }}">
            <div class="flex items-center gap-5">

                {{-- Blood Group Badge --}}
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0
                    {{ $req->urgency_level == 'emergency' ? 'bg-red-100' :
                       ($req->urgency_level == 'urgent' ? 'bg-yellow-100' : 'bg-blue-100') }}">
                    <span class="font-bold text-base
                        {{ $req->urgency_level == 'emergency' ? 'text-red-600' :
                           ($req->urgency_level == 'urgent' ? 'text-yellow-600' : 'text-blue-600') }}">
                        {{ $req->required_group }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap mb-1">
                        <span class="font-semibold text-gray-800">{{ $req->user->name }}</span>

                        {{-- Urgency --}}
                        @if($req->urgency_level == 'emergency')
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                🚨 Emergency
                            </span>
                        @elseif($req->urgency_level == 'urgent')
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                ⚠️ Urgent
                            </span>
                        @else
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                📅 Planned
                            </span>
                        @endif

                        {{-- Status --}}
                        @if($req->status == 'pending')
                            <span class="px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-full text-xs font-medium">
                                Pending
                            </span>
                        @elseif($req->status == 'fulfilled')
                            <span class="px-2 py-0.5 bg-green-50 text-green-700 border border-green-200 rounded-full text-xs font-medium">
                                ✓ Fulfilled
                            </span>
                        @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 border border-gray-200 rounded-full text-xs font-medium">
                                Cancelled
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 text-sm text-gray-500 flex-wrap">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ $req->user->email }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $req->created_at->format('d M Y, h:i A') }}
                        </span>
                        @if($req->notes)
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            {{ $req->notes }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Actions / Info --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if($req->status == 'fulfilled' && $req->bloodBank)
                        <div class="text-sm text-right">
                            <span class="block text-gray-500 text-xs">Fulfilled By:</span>
                            <span class="font-medium text-green-700">{{ $req->bloodBank->name }}</span>
                        </div>
                    @endif

                    @if($req->status == 'pending')
                    <form method="POST" action="{{ route('admin.requests.cancel', $req->id) }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </button>
                    </form>
                    @endif
                </div>

            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div class="text-gray-500 font-medium">No requests yet</div>
        </div>
        @endforelse
    </div>

    {{-- Filter Script --}}
    <script>
        function filterRequests(status) {
            // Tabs update
            ['all', 'pending', 'fulfilled', 'cancelled'].forEach(s => {
                const tab = document.getElementById('tab-' + s);
                if (s === status) {
                    tab.className = 'px-4 py-2 rounded-xl text-sm font-medium bg-gray-800 text-white transition-all';
                } else {
                    tab.className = 'px-4 py-2 rounded-xl text-sm font-medium bg-white text-gray-600 border border-gray-200 transition-all';
                }
            });

            // Items filter
            document.querySelectorAll('.request-item').forEach(item => {
                if (status === 'all' || item.dataset.status === status) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>

</x-app-layout>