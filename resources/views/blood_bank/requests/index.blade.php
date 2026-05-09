<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Blood Requests</h1>
        <p class="text-sm text-gray-500 mt-0.5">Provide blood to those in need</p>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Requests List --}}
    <div class="space-y-4">
        @forelse($requests as $req)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-6">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0
                {{ $req->urgency_level == 'emergency' ? 'bg-red-100' : ($req->urgency_level == 'urgent' ? 'bg-yellow-100' : 'bg-blue-100') }}">
                <span class="font-bold text-lg
                    {{ $req->urgency_level == 'emergency' ? 'text-red-600' : ($req->urgency_level == 'urgent' ? 'text-yellow-600' : 'text-blue-600') }}">
                    {{ $req->required_group }}
                </span>
            </div>
            
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <span class="font-semibold text-gray-800">{{ $req->user->name }} needs {{ $req->required_group }}</span>
                    @if($req->urgency_level == 'emergency')
                        <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">🚨 Emergency</span>
                    @elseif($req->urgency_level == 'urgent')
                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">⚠️ Urgent</span>
                    @else
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">📅 Planned</span>
                    @endif
                </div>
                <div class="text-sm text-gray-500 mb-1">Contact: {{ $req->user->email }} @if($req->user->phone) | {{ $req->user->phone }} @endif</div>
                @if($req->notes)
                    <div class="text-sm text-gray-500 bg-gray-50 p-2 rounded mt-1">{{ $req->notes }}</div>
                @endif
                <div class="text-xs text-gray-400 mt-2">{{ $req->created_at->format('d M Y, h:i A') }}</div>
            </div>

            <div class="flex flex-col items-end gap-2">
                @if($req->status == 'pending')
                    <form method="POST" action="{{ route('blood_bank.requests.fulfill', $req->id) }}">
                        @csrf
                        <button type="submit" onclick="return confirm('Are you sure you want to provide blood for this request?')"
                            class="px-5 py-2.5 bg-red-600 text-white rounded-xl text-sm font-medium hover:bg-red-700 transition-colors shadow-sm">
                            Provide Blood (Fulfill)
                        </button>
                    </form>
                @elseif($req->status == 'fulfilled' && $req->blood_bank_id == $bloodBank->id)
                    <span class="px-4 py-2 bg-green-50 text-green-700 border border-green-200 rounded-xl text-sm font-medium">
                        ✓ Provided by You
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div class="text-gray-500 font-medium">No active requests right now</div>
        </div>
        @endforelse
    </div>
    
    <div class="mt-6">
        {{ $requests->links() }}
    </div>
</x-app-layout>
