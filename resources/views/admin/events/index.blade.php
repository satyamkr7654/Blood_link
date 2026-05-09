<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Events Management</h1>
        <p class="text-sm text-gray-500 mt-0.5">Approve, reject, and monitor all blood donation camps</p>
    </x-slot>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Map View --}}
        <div class="lg:col-span-3 bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-3 px-2">Events Map Overview</h3>
            <div id="eventsMap" class="w-full rounded-xl border border-gray-200 shadow-inner" style="min-height: 400px; z-index: 10;"></div>
        </div>

        {{-- Events List --}}
        <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Event Details</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Organizer</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date & Venue</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($events as $event)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $event->title }}</div>
                                    <div class="text-xs text-gray-500 mt-1">Expected: {{ $event->expected_donors }} donors</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $event->organizer->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $event->organizer->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 font-medium">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, h:i A') }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5 truncate max-w-[200px]" title="{{ $event->venue }}">{{ $event->venue }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($event->status === 'approved')
                                        <span class="px-2.5 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-lg border border-green-200 uppercase">Approved</span>
                                    @elseif($event->status === 'rejected')
                                        <span class="px-2.5 py-1 bg-red-50 text-red-700 text-xs font-bold rounded-lg border border-red-200 uppercase">Rejected</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-yellow-50 text-yellow-700 text-xs font-bold rounded-lg border border-yellow-200 uppercase">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.events.status', $event->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 bg-green-50 text-green-600 hover:bg-green-100 rounded-lg text-sm font-medium transition" title="Approve">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.events.status', $event->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-sm font-medium transition" title="Reject">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">No events found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lg:col-span-3">
            {{ $events->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map centered on India
            const map = L.map('eventsMap').setView([20.5937, 78.9629], 4);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const eventsData = @json($mapEvents);
            let hasValidMarkers = false;
            const markers = [];

            eventsData.forEach(event => {
                if (event.latitude !== null && event.longitude !== null) {
                    hasValidMarkers = true;
                    
                    let markerColor = '#f59e0b'; // pending (yellow)
                    if (event.status === 'approved') markerColor = '#10b981'; // green
                    if (event.status === 'rejected') markerColor = '#ef4444'; // red

                    const circleMarker = L.circleMarker([event.latitude, event.longitude], {
                        radius: 8,
                        fillColor: markerColor,
                        color: "#fff",
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);

                    circleMarker.bindPopup(`
                        <div class="font-bold text-gray-800">${event.title}</div>
                        <div class="text-xs text-gray-600 mt-1">${event.organizer_name}</div>
                        <div class="text-xs text-gray-500 mt-1">${new Date(event.event_date).toLocaleString()}</div>
                        <div class="text-xs text-gray-500 mt-1">${event.location_label}</div>
                        <div class="text-xs font-medium uppercase mt-2" style="color: ${markerColor}">${event.status}</div>
                    `);

                    markers.push([event.latitude, event.longitude]);
                }
            });

            // Adjust map view to fit all markers if any exist
            if (hasValidMarkers && markers.length > 0) {
                const bounds = L.latLngBounds(markers);
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        });
    </script>
</x-app-layout>
