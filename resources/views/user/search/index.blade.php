<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Search Blood</h1>
        <p class="text-sm text-gray-500 mt-0.5">Find blood in your area</p>
    </x-slot>

    {{-- Search Form --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
        <form method="POST" action="{{ route('user.search.results') }}">
            @csrf
            <div class="flex gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Blood Group</label>
                    <div class="grid grid-cols-8 gap-2">
                        @foreach($groups as $g)
                        <label class="cursor-pointer">
                            <input type="radio" name="blood_group" value="{{ $g }}"
                                {{ isset($group) && $group == $g ? 'checked' : '' }}
                                class="sr-only peer">
                            <div class="text-center py-3 border-2 border-gray-200 rounded-xl text-sm font-bold text-gray-600
                                peer-checked:border-red-600 peer-checked:bg-red-600 peer-checked:text-white
                                hover:border-red-300 transition-all">
                                {{ $g }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit"
                    class="flex items-center gap-2 bg-red-600 text-white px-8 py-3 rounded-xl font-medium hover:bg-red-700 transition-colors whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
            </div>
        </form>
    </div>

    {{-- Map --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">
                @isset($group)
                    {{ $group }} — Available Blood Banks
                @else
                    All Verified Blood Banks
                @endisset
            </h3>
            <div class="flex items-center gap-4 text-xs text-gray-500">
                <span class="flex items-center gap-1">
                    <span class="w-3 h-3 bg-red-500 rounded-full inline-block"></span> Blood Bank
                </span>
                <span class="flex items-center gap-1">
                    <span class="w-3 h-3 bg-green-500 rounded-full inline-block"></span> Available
                </span>
                <span class="flex items-center gap-1">
                    <span class="w-3 h-3 bg-blue-500 rounded-full inline-block"></span> Your Location
                </span>
            </div>
        </div>
        <div id="map" style="height: 420px; width: 100%; z-index: 0;"></div>
    </div>

    {{-- Results --}}
    @isset($stocks)
    <div class="mb-4 flex items-center gap-2">
        <span class="text-lg font-semibold text-gray-800">Results for</span>
        <span class="bg-red-600 text-white px-3 py-1 rounded-full font-bold">{{ $group }}</span>
        <span class="text-gray-500 text-sm">— {{ $stocks->count() }} blood banks found</span>
    </div>

    @if($stocks->count() > 0)
        <div class="grid gap-4">
            @foreach($stocks as $stock)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="text-red-600 font-bold text-lg">{{ $group }}</span>
                </div>
                <div class="flex-1">
                    <div class="font-semibold text-gray-800 text-lg">{{ $stock->bloodBank->name }}</div>

                    {{-- ⭐ Rating --}}
                    @php
                        $bankAvg   = round($stock->bloodBank->ratings()->avg('rating') ?? 0, 1);
                        $bankTotal = $stock->bloodBank->ratings()->count();
                    @endphp
                    <div class="flex items-center gap-1.5 mt-1 mb-1">
                        @if($bankTotal > 0)
                            @for($s = 1; $s <= 5; $s++)
                                <span style="font-size:15px; color:{{ $s <= round($bankAvg) ? '#f59e0b' : '#d1d5db' }};">★</span>
                            @endfor
                            <span class="text-sm font-semibold text-gray-700">{{ $bankAvg }}</span>
                            <span class="text-xs text-gray-400">({{ $bankTotal }} review{{ $bankTotal !== 1 ? 's' : '' }})</span>
                        @else
                            @for($s = 1; $s <= 5; $s++)
                                <span style="font-size:15px; color:#d1d5db;">★</span>
                            @endfor
                            <span class="text-xs text-gray-400 ml-1">No reviews yet</span>
                        @endif
                    </div>

                    <div class="text-sm text-gray-500 flex items-center gap-1">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        {{ $stock->bloodBank->address }}
                    </div>
                    <div class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ $stock->bloodBank->contact }}
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $stock->units_available }}</div>
                    <div class="text-xs text-gray-400 mt-1">units available</div>
                </div>
                <a href="tel:{{ $stock->bloodBank->contact }}"
                   class="flex items-center gap-2 bg-green-50 text-green-700 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-green-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Contact
                </a>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/>
                </svg>
            </div>
            <div class="text-gray-600 font-medium">{{ $group }} blood is currently unavailable</div>
            <a href="{{ route('user.requests.create') }}"
               class="inline-flex items-center gap-2 mt-4 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-red-700">
                Raise a Request →
            </a>
        </div>
    @endif
    @endisset

    {{-- Leaflet CSS & JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const bloodBanks = @json($allBanks);
        const availableBankIds = @json(isset($stocks) ? $stocks->pluck('blood_bank_id') : []);

        // Map initialize - default India center
        const map = L.map('map').setView([20.5937, 78.9629], 5);

        // OpenStreetMap tiles - free and open
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Custom red marker
        function redIcon() {
            return L.divIcon({
                className: '',
                html: `<div style="
                    width:32px;height:32px;
                    background:#EF4444;
                    border:3px solid white;
                    border-radius:50% 50% 50% 0;
                    transform:rotate(-45deg);
                    box-shadow:0 2px 8px rgba(0,0,0,0.3);
                "></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });
        }

        // Green marker - available
        function greenIcon() {
            return L.divIcon({
                className: '',
                html: `<div style="
                    width:32px;height:32px;
                    background:#22C55E;
                    border:3px solid white;
                    border-radius:50% 50% 50% 0;
                    transform:rotate(-45deg);
                    box-shadow:0 2px 8px rgba(0,0,0,0.3);
                "></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });
        }

        // Blue marker - user location
        function blueIcon() {
            return L.divIcon({
                className: '',
                html: `<div style="
                    width:18px;height:18px;
                    background:#3B82F6;
                    border:3px solid white;
                    border-radius:50%;
                    box-shadow:0 0 0 6px rgba(59,130,246,0.2);
                "></div>`,
                iconSize: [18, 18],
                iconAnchor: [9, 9],
            });
        }

        // Add blood bank markers
        const bounds = [];

        bloodBanks.forEach(function(bank) {
            if (!bank.latitude || !bank.longitude ||
                (bank.latitude == 0 && bank.longitude == 0)) return;

            const lat = parseFloat(bank.latitude);
            const lng = parseFloat(bank.longitude);
            const isAvailable = availableBankIds.includes(bank.id);

            const marker = L.marker([lat, lng], {
                icon: isAvailable ? greenIcon() : redIcon()
            }).addTo(map);

            // Rating stars for popup
            const avgR  = parseFloat(bank.average_rating) || 0;
            const totR  = parseInt(bank.total_ratings)   || 0;
            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                starsHtml += `<span style="color:${i <= Math.round(avgR) ? '#f59e0b' : '#d1d5db'};font-size:16px;">★</span>`;
            }
            const ratingHtml = totR > 0
                ? `<div style="margin-bottom:8px;">${starsHtml} <span style="font-size:12px;color:#6b7280;">${avgR} (${totR} review${totR !== 1 ? 's' : ''})</span></div>`
                : `<div style="margin-bottom:8px;">${starsHtml} <span style="font-size:12px;color:#9ca3af;">No reviews</span></div>`;

            marker.bindPopup(`
                <div style="min-width:210px;font-family:sans-serif;padding:4px;">
                    <div style="font-weight:700;font-size:15px;margin-bottom:4px;color:#111;">
                        🏥 ${bank.name}
                    </div>
                    ${ratingHtml}
                    <div style="font-size:13px;color:#555;margin-bottom:4px;">
                        📍 ${bank.address}
                    </div>
                    <div style="font-size:13px;color:#555;margin-bottom:8px;">
                        📞 <a href="tel:${bank.contact}" style="color:#2563eb;">${bank.contact}</a>
                    </div>
                    <div style="font-size:12px;font-weight:600;padding:4px 10px;border-radius:6px;
                        background:${isAvailable ? '#dcfce7' : '#fee2e2'};
                        color:${isAvailable ? '#15803d' : '#991b1b'};">
                        ${isAvailable ? '✓ Blood Available' : '✗ Not Available'}
                    </div>
                </div>
            `);

            bounds.push([lat, lng]);
        });

        // Fit map to markers
        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [50, 50] });
        }

        // Detect user's location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                const userLat = pos.coords.latitude;
                const userLng = pos.coords.longitude;

                L.marker([userLat, userLng], { icon: blueIcon() })
                    .addTo(map)
                    .bindPopup('<b>📍 Your Location</b>')
                    .openPopup();

                // If no bank markers, center on user
                if (bounds.length === 0) {
                    map.setView([userLat, userLng], 13);
                }
            });
        }
    </script>

</x-app-layout>