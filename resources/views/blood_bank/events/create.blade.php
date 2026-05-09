<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('blood_bank.events.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">New Donation Event</h1>
                <p class="text-sm text-gray-500 mt-0.5">Schedule a blood donation camp</p>
            </div>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    @foreach($errors->all() as $error)<p class="text-sm">• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('blood_bank.events.store') }}">
                @csrf
                <input type="hidden" name="latitude" id="event_latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="event_longitude" value="{{ old('longitude') }}">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Event Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Mega Blood Donation Camp">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Date & Time *</label>
                            <input type="datetime-local" name="event_date" value="{{ old('event_date') }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Expected Donors</label>
                            <input type="number" name="expected_donors" value="{{ old('expected_donors', 50) }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500" min="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Venue *</label>
                        <input type="text" id="venue_input" name="venue" value="{{ old('venue') }}"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Birla Auditorium, Jaipur">
                        <p class="text-xs text-gray-500 mt-1">Add address + pincode (e.g. "Birla Auditorium, Jaipur 302001") for an accurate map pin.</p>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-sm font-medium text-gray-700">Pin Exact Location on Map</label>
                            <button type="button" id="find_on_map_btn" class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                                Find by Address
                            </button>
                        </div>
                        <div id="event_location_map" class="w-full rounded-xl border border-gray-200" style="height: 280px;"></div>
                        <p class="text-xs text-gray-500 mt-2">Click on the map or drag the marker - the event will be saved with this exact pin location.</p>
                        <p id="selected_coords_text" class="text-xs text-gray-600 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Description (Optional)</label>
                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Event ke baare mein details...">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full bg-red-600 text-white py-3 rounded-xl font-medium hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const defaultLat = Number(@json($defaultLatitude ?? 26.9124));
            const defaultLng = Number(@json($defaultLongitude ?? 75.7873));
            const oldLat = @json(old('latitude'));
            const oldLng = @json(old('longitude'));

            const latitudeInput = document.getElementById('event_latitude');
            const longitudeInput = document.getElementById('event_longitude');
            const venueInput = document.getElementById('venue_input');
            const coordsText = document.getElementById('selected_coords_text');
            const findBtn = document.getElementById('find_on_map_btn');

            const initialLat = oldLat ? Number(oldLat) : defaultLat;
            const initialLng = oldLng ? Number(oldLng) : defaultLng;

            const map = L.map('event_location_map').setView([initialLat, initialLng], 13);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

            function updateCoordinates(lat, lng) {
                const normalizedLat = Number(lat.toFixed(7));
                const normalizedLng = Number(lng.toFixed(7));

                latitudeInput.value = normalizedLat;
                longitudeInput.value = normalizedLng;
                coordsText.textContent = `Selected Pin: ${normalizedLat}, ${normalizedLng}`;
            }

            updateCoordinates(initialLat, initialLng);

            marker.on('dragend', function (event) {
                const { lat, lng } = event.target.getLatLng();
                updateCoordinates(lat, lng);
            });

            map.on('click', function (event) {
                const { lat, lng } = event.latlng;
                marker.setLatLng([lat, lng]);
                updateCoordinates(lat, lng);
            });

            findBtn.addEventListener('click', async function () {
                const query = (venueInput.value || '').trim();
                if (!query) {
                    coordsText.textContent = 'Please enter a venue/address first.';
                    return;
                }

                findBtn.disabled = true;
                findBtn.textContent = 'Finding...';

                try {
                    const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=in&q=${encodeURIComponent(query)}`;
                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const results = await response.json();

                    if (Array.isArray(results) && results.length > 0) {
                        const lat = Number(results[0].lat);
                        const lng = Number(results[0].lon);
                        marker.setLatLng([lat, lng]);
                        map.setView([lat, lng], 16);
                        updateCoordinates(lat, lng);
                    } else {
                        coordsText.textContent = 'Address not found. Please drop the pin manually on the map.';
                    }
                } catch (error) {
                    coordsText.textContent = 'Could not find the location. Please drop the pin manually on the map.';
                } finally {
                    findBtn.disabled = false;
                    findBtn.textContent = 'Find by Address';
                }
            });
        });
    </script>
</x-app-layout>