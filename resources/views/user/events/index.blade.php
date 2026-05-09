<x-app-layout>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-rose-400">Blood Donation Camps</h1>
                <p class="text-sm text-gray-500 mt-1 font-medium">Join upcoming camps and save lives in your community.</p>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div class="font-medium">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <div class="font-medium">{{ session('error') }}</div>
        </div>
    @endif

    @php
        $currentUserLatitude = auth()->user()->latitude;
        $currentUserLongitude = auth()->user()->longitude;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($events as $event)
        @php
            $eventLatitude = $event->latitude ?? optional(optional($event->organizer)->bloodBank)->latitude;
            $eventLongitude = $event->longitude ?? optional(optional($event->organizer)->bloodBank)->longitude;
            $exactAddress = $event->venue ?: (optional(optional($event->organizer)->bloodBank)->address ?? 'Location unavailable');
        @endphp
        <div class="group relative bg-white/80 backdrop-blur-xl rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_40px_rgb(0,0,0,0.08)] border border-white/60 hover:border-red-100 transition-all duration-300 flex flex-col overflow-hidden">
            
            {{-- Decorative Gradient Blob --}}
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-gradient-to-br from-red-100 to-rose-50 rounded-full blur-3xl opacity-50 group-hover:opacity-100 transition-opacity z-0"></div>

            <div class="relative z-10">
                <div class="flex items-start justify-between mb-5">
                    {{-- Calendar Icon --}}
                    <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-rose-100 text-red-600 rounded-2xl flex flex-col items-center justify-center flex-shrink-0 shadow-sm border border-red-100/50">
                        <span class="text-xs font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</span>
                        <span class="text-2xl font-black leading-none mt-0.5">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</span>
                    </div>
                    
                    {{-- Status Badge --}}
                    @if($event->is_registered)
                        <div class="bg-green-100/80 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 backdrop-blur-md border border-green-200/50">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Registered
                        </div>
                    @else
                        <div class="bg-blue-50/80 text-blue-600 px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 backdrop-blur-md border border-blue-100/50">
                            Upcoming
                        </div>
                    @endif
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 leading-tight">{{ $event->title }}</h3>
                
                <div class="space-y-2.5 mb-5">
                    <div class="flex items-start gap-2.5 text-sm text-gray-600">
                        <div class="mt-0.5 p-1 bg-gray-50 rounded-lg text-gray-400">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="line-clamp-2 leading-relaxed">{{ $event->venue }}</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-sm text-gray-600">
                        <div class="p-1 bg-gray-50 rounded-lg text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($event->event_date)->format('h:i A') }}</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-sm text-gray-600">
                        <div class="p-1 bg-gray-50 rounded-lg text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="font-bold text-gray-800">{{ $event->organizer->name }}</span>
                    </div>
                </div>

                @if($event->description)
                <div class="text-sm text-gray-500 bg-gray-50/50 p-3.5 rounded-xl mb-5 line-clamp-2 border border-gray-100/50 leading-relaxed">
                    {{ $event->description }}
                </div>
                @endif
            </div>

            <div class="mt-auto relative z-10 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex -space-x-2">
                        {{-- Fake avatars for visual appeal, can be replaced with real user avatars later --}}
                        <div class="w-7 h-7 rounded-full border-2 border-white bg-red-100 flex items-center justify-center text-[10px] font-bold text-red-600"></div>
                        <div class="w-7 h-7 rounded-full border-2 border-white bg-blue-100 flex items-center justify-center text-[10px] font-bold text-blue-600"></div>
                        <div class="w-7 h-7 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-600">+</div>
                    </div>
                    <div class="text-xs font-medium text-gray-500">
                        <span class="text-gray-900 font-bold">{{ $event->attendees_count }}</span> 
                        / {{ $event->expected_donors ?: '∞' }} Registered
                    </div>
                </div>
                
                @if($eventLatitude !== null && $eventLongitude !== null)
                    <button
                        type="button"
                        class="w-full mb-3 py-2.5 px-4 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2"
                        onclick="openEventMapModal({
                            title: @js($event->title),
                            venue: @js($exactAddress),
                            latitude: {{ (float) $eventLatitude }},
                            longitude: {{ (float) $eventLongitude }},
                            organizer: @js($event->organizer->name)
                        })"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 01.553-.894L9 2m0 18l6-3m-6 3V2m6 15l6 3m-6-3V2m6 3l-6-3"/></svg>
                        View on Map
                    </button>
                @endif

                <form action="{{ route('user.events.register', $event->id) }}" method="POST">
                    @csrf
                    @if($event->is_registered)
                        <button type="submit" 
                            class="w-full py-3.5 px-4 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2 group">
                            <span>Cancel Registration</span>
                        </button>
                    @else
                        <button type="submit" 
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 text-white rounded-xl text-sm font-bold shadow-[0_4px_14px_0_rgba(220,38,38,0.39)] hover:shadow-[0_6px_20px_rgba(220,38,38,0.23)] hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            I Will Donate
                        </button>
                    @endif
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white/80 backdrop-blur-xl rounded-3xl p-16 shadow-sm border border-white text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-gray-50 to-gray-100 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner border border-gray-200/50">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No Upcoming Camps</h3>
            <p class="text-gray-500 max-w-sm mx-auto">There are no blood donation camps scheduled at the moment. Please check back later!</p>
        </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $events->links() }}
    </div>

    <div id="eventMapModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50" onclick="closeEventMapModal()"></div>
        <div class="relative mx-auto mt-16 w-[92%] max-w-3xl bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between gap-3">
                <div>
                    <h3 id="eventMapModalTitle" class="text-lg font-bold text-gray-900">Event Location</h3>
                    <p id="eventMapModalVenue" class="text-sm text-gray-600 mt-0.5"></p>
                    <p id="eventMapModalHint" class="text-xs text-gray-500 mt-1"></p>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-700" onclick="closeEventMapModal()">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="eventMapContainer" class="w-full" style="height: 360px;"></div>
            <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 text-right">
                <a id="eventMapDirectionsLink" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition-colors">
                    Open in Google Maps
                </a>
            </div>
        </div>
    </div>

    <script>
        let eventMap = null;
        let eventMapMarker = null;
        let userMapMarker = null;
        let eventUserLine = null;
        const fallbackUserLatitude = @json($currentUserLatitude);
        const fallbackUserLongitude = @json($currentUserLongitude);

        function getUserLocation() {
            return new Promise((resolve) => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => resolve({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            source: 'live'
                        }),
                        () => {
                            if (fallbackUserLatitude !== null && fallbackUserLongitude !== null) {
                                resolve({
                                    latitude: Number(fallbackUserLatitude),
                                    longitude: Number(fallbackUserLongitude),
                                    source: 'profile'
                                });
                                return;
                            }
                            resolve(null);
                        },
                        { enableHighAccuracy: true, timeout: 7000 }
                    );
                } else if (fallbackUserLatitude !== null && fallbackUserLongitude !== null) {
                    resolve({
                        latitude: Number(fallbackUserLatitude),
                        longitude: Number(fallbackUserLongitude),
                        source: 'profile'
                    });
                } else {
                    resolve(null);
                }
            });
        }

        async function getRoadRoute(startLat, startLng, endLat, endLng) {
            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${endLng},${endLat}?overview=full&geometries=geojson`;
                const response = await fetch(url);
                const data = await response.json();

                if (!data || data.code !== 'Ok' || !Array.isArray(data.routes) || data.routes.length === 0) {
                    return null;
                }

                const route = data.routes[0];
                const coordinates = route.geometry?.coordinates || [];
                if (!coordinates.length) {
                    return null;
                }

                return {
                    points: coordinates.map((point) => [point[1], point[0]]),
                    distanceKm: route.distance ? (route.distance / 1000).toFixed(1) : null,
                    durationMin: route.duration ? Math.round(route.duration / 60) : null
                };
            } catch (error) {
                return null;
            }
        }

        async function openEventMapModal(eventData) {
            const modal = document.getElementById('eventMapModal');
            const title = document.getElementById('eventMapModalTitle');
            const venue = document.getElementById('eventMapModalVenue');
            const hint = document.getElementById('eventMapModalHint');
            const directionsLink = document.getElementById('eventMapDirectionsLink');

            title.textContent = eventData.title;
            venue.textContent = eventData.venue;
            hint.textContent = 'Event location and your location are marked on map.';
            directionsLink.href = `https://www.google.com/maps?q=${eventData.latitude},${eventData.longitude} (${encodeURIComponent(eventData.venue)})`;

            modal.classList.remove('hidden');

            setTimeout(() => {
                if (!eventMap) {
                    eventMap = L.map('eventMapContainer').setView([eventData.latitude, eventData.longitude], 15);
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(eventMap);
                }

                if (eventMapMarker) {
                    eventMap.removeLayer(eventMapMarker);
                }
                if (userMapMarker) {
                    eventMap.removeLayer(userMapMarker);
                }
                if (eventUserLine) {
                    eventMap.removeLayer(eventUserLine);
                }

                eventMapMarker = L.marker([eventData.latitude, eventData.longitude]).addTo(eventMap);
                eventMapMarker.bindPopup(`<b>${eventData.title}</b><br>${eventData.venue}<br><span style="color:#6b7280;font-size:12px;">Organizer: ${eventData.organizer}</span>`).openPopup();

                eventMap.setView([eventData.latitude, eventData.longitude], 15);
                eventMap.invalidateSize();
            }, 50);

            const userLocation = await getUserLocation();
            if (!userLocation || !eventMap) {
                hint.textContent = 'Event location marked. Your location unavailable (permission/profile location required).';
                return;
            }

            userMapMarker = L.circleMarker([userLocation.latitude, userLocation.longitude], {
                radius: 8,
                fillColor: '#2563eb',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(eventMap);

            userMapMarker.bindPopup(
                userLocation.source === 'live'
                    ? '<b>Your current location</b>'
                    : '<b>Your saved profile location</b>'
            );
            userMapMarker.bindTooltip('Your Location', {
                permanent: true,
                direction: 'top',
                offset: [0, -10],
                className: 'font-semibold text-xs'
            }).openTooltip();

            const route = await getRoadRoute(
                userLocation.latitude,
                userLocation.longitude,
                eventData.latitude,
                eventData.longitude
            );

            if (route && route.points.length > 1) {
                eventUserLine = L.polyline(route.points, {
                    color: '#2563eb',
                    weight: 5,
                    opacity: 0.85
                }).addTo(eventMap);

                eventMap.fitBounds(eventUserLine.getBounds(), { padding: [40, 40] });

                const routeMeta = [];
                if (route.distanceKm) routeMeta.push(`${route.distanceKm} km`);
                if (route.durationMin) routeMeta.push(`~${route.durationMin} min`);
                const routeInfoText = routeMeta.length ? ` Route: ${routeMeta.join(' • ')}` : '';

                hint.textContent = userLocation.source === 'live'
                    ? `Road route shown from your live location to the event.${routeInfoText}`
                    : `Road route shown from your saved profile location to the event.${routeInfoText}`;
            } else {
                eventUserLine = L.polyline([
                    [eventData.latitude, eventData.longitude],
                    [userLocation.latitude, userLocation.longitude]
                ], {
                    color: '#94a3b8',
                    weight: 3,
                    dashArray: '6, 6'
                }).addTo(eventMap);

                const bounds = L.latLngBounds([
                    [eventData.latitude, eventData.longitude],
                    [userLocation.latitude, userLocation.longitude]
                ]);
                eventMap.fitBounds(bounds, { padding: [40, 40] });

                hint.textContent = 'Road route unavailable, straight connection line shown.';
            }
        }

        function closeEventMapModal() {
            document.getElementById('eventMapModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
