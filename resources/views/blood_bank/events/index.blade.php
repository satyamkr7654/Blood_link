<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Donation Events</h1>
                <p class="text-sm text-gray-500 mt-0.5">Manage blood donation camps</p>
        </div>
    </x-slot>

    <x-slot name="headerRight">
        <a href="{{ route('blood_bank.events.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:bg-red-700 hover:shadow-md transition-all">
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </span>
            New Event
        </a>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @forelse($events as $event)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-4 flex items-center gap-6">
        <div class="bg-red-600 text-white rounded-2xl p-4 text-center min-w-[70px]">
            <div class="text-2xl font-bold leading-none">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</div>
            <div class="text-xs font-medium mt-1">{{ \Carbon\Carbon::parse($event->event_date)->format('M Y') }}</div>
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-2">
                <div class="font-semibold text-gray-800 text-lg">{{ $event->title }}</div>
                @if($event->status === 'approved')
                    <span class="px-2.5 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-lg border border-green-200 uppercase">Live</span>
                @elseif($event->status === 'rejected')
                    <span class="px-2.5 py-1 bg-red-50 text-red-700 text-xs font-bold rounded-lg border border-red-200 uppercase">Rejected</span>
                @else
                    <span class="px-2.5 py-1 bg-yellow-50 text-yellow-700 text-xs font-bold rounded-lg border border-yellow-200 uppercase">Pending Request</span>
                @endif
            </div>
            <div class="flex items-center gap-4 mt-1.5 text-sm text-gray-500">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    {{ $event->venue }}
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ \Carbon\Carbon::parse($event->event_date)->format('h:i A') }}
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
                    {{ $event->expected_donors }} donors expected
                </span>
            </div>
            @if($event->description)
                <div class="text-sm text-gray-400 mt-1">{{ $event->description }}</div>
            @endif
        </div>
        <div class="flex flex-col gap-2">
            <a href="{{ route('blood_bank.events.attendees', $event->id) }}"
                class="flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm font-medium hover:bg-blue-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                View Attendees
            </a>
            <form method="POST" action="{{ route('blood_bank.events.destroy', $event->id) }}">
                @csrf @method('DELETE')
                <button type="submit"
                    onclick="return confirm('Do you want to delete this event?')"
                    class="w-full flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div class="text-gray-500 font-medium">No events available yet</div>
        <a href="{{ route('blood_bank.events.create') }}" class="inline-block mt-3 text-red-600 text-sm hover:underline">Create your first event →</a>
    </div>
    @endforelse
</x-app-layout>