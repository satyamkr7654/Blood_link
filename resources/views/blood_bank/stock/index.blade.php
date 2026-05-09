<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Blood Stock Management</h1>
        <p class="text-sm text-gray-500 mt-0.5">Update stock in real time</p>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($autoRemovedUnits > 0)
        <div class="bg-gray-50 border border-gray-200 text-gray-700 px-4 py-3 rounded-xl mb-6">
            Auto cleanup complete: {{ $autoRemovedUnits }} expired units removed from stock totals.
        </div>
    @endif

    @if($expiringSoonBatches->count() > 0)
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl mb-6">
            <div class="font-semibold mb-1">Expiry Alert (within 3 days)</div>
            <div class="text-sm">
                {{ $expiringSoonBatches->count() }} batch(es) need attention:
                {{ $expiringSoonBatches->map(fn($b) => $b->stock->group_type.' ('.$b->units.'u, '.$b->expiry_date->format('d M').')')->join(', ') }}
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('blood_bank.stock.update') }}">
        @csrf
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            @foreach($groups as $group)
            @php
                $key = str_replace(['+','-'], ['plus','minus'], $group);
                $units = $stocks[$group]->units_available ?? 0;
                $status = $units >= 50 ? 'adequate' : ($units > 0 ? 'low' : 'empty');
                $colors = [
                    'adequate' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'badge' => 'bg-green-100 text-green-700', 'label' => 'Adequate'],
                    'low'      => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-200', 'badge' => 'bg-yellow-100 text-yellow-700', 'label' => 'Low'],
                    'empty'    => ['bg' => 'bg-red-50',   'border' => 'border-red-200',    'badge' => 'bg-red-100 text-red-700',       'label' => 'Empty'],
                ];
                $c = $colors[$status];
            @endphp
            <div class="{{ $c['bg'] }} border {{ $c['border'] }} rounded-2xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-2xl font-bold text-gray-800">{{ $group }}</span>
                    <span class="text-xs font-medium px-2 py-1 rounded-full {{ $c['badge'] }}">{{ $c['label'] }}</span>
                </div>
                <input type="number"
                    name="stock[{{ $key }}]"
                    value="{{ $units }}"
                    min="0"
                    class="w-full border-gray-300 rounded-xl text-center text-lg font-semibold focus:ring-red-500 focus:border-red-500">
                <div class="text-xs text-gray-400 text-center mt-2">units available</div>
            </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <div class="font-medium text-gray-800">{{ $bloodBank->name }}</div>
                <div class="text-sm text-gray-400">Save after updating stock values</div>
            </div>
            <button type="submit"
                class="flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Save Stock
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4">Add Expiry-Tracked Batch</h3>
            <form method="POST" action="{{ route('blood_bank.stock.batches.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Blood Group</label>
                    <select name="group_type" class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500">
                        @foreach($groups as $group)
                            <option value="{{ $group }}">{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Units</label>
                    <input type="number" name="units" min="1" class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date" min="{{ now()->toDateString() }}" class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500" required>
                </div>
                <button type="submit" class="bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-red-700 transition-colors">
                    Add Batch
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-semibold text-gray-800 mb-4">Tracked Batches</h3>
            <div class="space-y-2 max-h-72 overflow-y-auto">
                @forelse($trackedBatches as $batch)
                    @php
                        $daysLeft = now()->startOfDay()->diffInDays($batch->expiry_date, false);
                        $badgeClass = $daysLeft <= 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700';
                    @endphp
                    <div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 bg-gray-50">
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $batch->stock->group_type }} - {{ $batch->units }} units</div>
                            <div class="text-xs text-gray-500">Expires on {{ $batch->expiry_date->format('d M Y') }}</div>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ $daysLeft }} day{{ $daysLeft === 1 ? '' : 's' }} left
                        </span>
                    </div>
                @empty
                    <div class="text-sm text-gray-500">No expiry-tracked batches yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>