<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">🧾 Digital Records</h1>
                <p class="text-sm text-gray-500 mt-0.5">Donor & recipient records for {{ $bloodBank->name }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('blood_bank.records.pdf', ['type' => $type]) }}"
                    class="px-4 py-2 bg-gray-800 text-white rounded-xl text-sm font-medium hover:bg-gray-700 shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download PDF
                </a>
                <button onclick="document.getElementById('addRecordModal').classList.remove('hidden')"
                    class="px-4 py-2 bg-red-600 text-white rounded-xl text-sm font-medium hover:bg-red-700 shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Record
                </button>
            </div>
        </div>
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

    {{-- ── Stat Counts ── --}}
    <div class="grid grid-cols-2 gap-4 mb-5">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-lg">🩸</div>
            <div>
                <div class="text-2xl font-bold text-green-600">{{ $donorCount }}</div>
                <div class="text-xs text-gray-500">Donor Records</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-lg">🏥</div>
            <div>
                <div class="text-2xl font-bold text-blue-600">{{ $recipientCount }}</div>
                <div class="text-xs text-gray-500">Recipient Records</div>
            </div>
        </div>
    </div>

    {{-- ── Filter Bar ── --}}
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-5">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <div class="flex gap-1 bg-gray-100 rounded-xl p-1">
                @foreach(['all' => 'All', 'donor' => '🩸 Donors', 'recipient' => '🏥 Recipients'] as $val => $label)
                    <a href="{{ request()->fullUrlWithQuery(['type' => $val, 'search' => $search]) }}"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                            {{ $type === $val ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="flex-1 min-w-48">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or blood group…"
                    class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl text-sm font-medium hover:bg-red-700 transition-colors">Search</button>
            @if($search)
                <a href="{{ route('blood_bank.records.index', ['type' => $type]) }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- ── Records Table ── --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($records->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50">
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Blood Group</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Units</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Contact</th>
                            <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Notes</th>
                            <th class="py-3 px-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($records as $record)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4">
                                @if($record->record_type === 'donor')
                                    <span class="px-2 py-0.5 bg-green-50 text-green-700 border border-green-200 rounded-full text-xs font-medium">🩸 Donor</span>
                                @else
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-medium">🏥 Recipient</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $record->person_name }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 bg-red-50 text-red-700 rounded font-bold text-xs">{{ $record->blood_group }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-600">{{ $record->units }} u</td>
                            <td class="py-3 px-4 text-gray-500 whitespace-nowrap">{{ $record->date->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $record->contact ?? '—' }}</td>
                            <td class="py-3 px-4 text-gray-400 max-w-xs truncate">{{ $record->notes ?? '—' }}</td>
                            <td class="py-3 px-4">
                                <form method="POST" action="{{ route('blood_bank.records.destroy', $record->id) }}"
                                    onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-100">
                {{ $records->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-5xl mb-3">🧾</div>
                <div class="text-gray-500 font-medium">No records found</div>
                <div class="text-sm text-gray-400 mt-1">Add your first record using the button above</div>
            </div>
        @endif
    </div>

    {{-- ── Add Record Modal ── --}}
    <div id="addRecordModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Add New Record</h3>
                <button onclick="document.getElementById('addRecordModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('blood_bank.records.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Record Type *</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-2 border border-gray-200 rounded-xl p-3 cursor-pointer has-[:checked]:border-green-500 has-[:checked]:bg-green-50 transition-colors">
                            <input type="radio" name="record_type" value="donor" class="text-green-600" checked>
                            <span class="text-sm font-medium">🩸 Donor</span>
                        </label>
                        <label class="flex-1 flex items-center gap-2 border border-gray-200 rounded-xl p-3 cursor-pointer has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-colors">
                            <input type="radio" name="record_type" value="recipient" class="text-blue-600">
                            <span class="text-sm font-medium">🏥 Recipient</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Person Name *</label>
                    <input type="text" name="person_name" required maxlength="255" placeholder="Full name"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Blood Group *</label>
                        <select name="blood_group" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <option value="">Select</option>
                            @foreach($groups as $group)
                                <option value="{{ $group }}">{{ $group }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Units *</label>
                        <input type="number" name="units" min="1" max="9999" required placeholder="e.g. 2"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                        <input type="date" name="date" max="{{ date('Y-m-d') }}" required
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact</label>
                    <input type="text" name="contact" maxlength="50" placeholder="Phone number (optional)"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="2" maxlength="1000" placeholder="Additional notes (optional)"
                        class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"></textarea>
                </div>
                <button type="submit"
                    class="w-full py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
                    Save Record
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
