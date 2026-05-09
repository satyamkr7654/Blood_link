<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">⭐ My Ratings & Reviews</h1>
        <p class="text-sm text-gray-500 mt-0.5">What users say about {{ $bloodBank->name }}</p>
    </x-slot>

    {{-- ── Rating Summary ── --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
        <div class="flex flex-col md:flex-row items-center gap-8">

            {{-- Big average number --}}
            <div class="text-center flex-shrink-0">
                <div class="text-6xl font-black text-gray-800">{{ $avgRating }}</div>
                <div class="flex justify-center gap-0.5 mt-2">
                    @for($s = 1; $s <= 5; $s++)
                        <svg class="w-6 h-6 {{ $s <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <div class="text-sm text-gray-400 mt-1">{{ $totalRatings }} review{{ $totalRatings !== 1 ? 's' : '' }}</div>
            </div>

            {{-- Distribution bars --}}
            <div class="flex-1 w-full space-y-2">
                @foreach($distribution as $stars => $count)
                    @php $pct = $totalRatings > 0 ? round(($count / $totalRatings) * 100) : 0; @endphp
                    <div class="flex items-center gap-3">
                        {{-- Star label --}}
                        <div class="flex items-center gap-1 w-12 flex-shrink-0">
                            <span class="text-sm font-bold text-gray-700">{{ $stars }}</span>
                            <span style="color:#f59e0b; font-size:14px;">★</span>
                        </div>

                        {{-- Bar track --}}
                        <div class="flex-1 rounded-full overflow-hidden" style="height:18px; background:#f3f4f6;">
                            <div style="
                                width: {{ $pct }}%;
                                height: 100%;
                                border-radius: 9999px;
                                background: linear-gradient(to right, #dc2626, #f59e0b);
                                transition: width 0.6s ease;
                                min-width: {{ $pct > 0 ? '24px' : '0' }};
                                display: flex;
                                align-items: center;
                                justify-content: flex-end;
                                padding-right: 6px;
                            ">
                                @if($pct > 0)
                                    <span style="color:white; font-size:10px; font-weight:700; white-space:nowrap;">{{ $pct }}%</span>
                                @endif
                            </div>
                        </div>

                        {{-- Count --}}
                        <div class="w-6 text-right text-sm font-semibold text-gray-600">{{ $count }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Individual Reviews ── --}}
    @if($ratings->count())
        <div class="space-y-4">
            @foreach($ratings as $rating)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-red-600 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr($rating->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">{{ $rating->user->name }}</div>
                            <div class="text-xs text-gray-400">{{ $rating->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        @for($s = 1; $s <= 5; $s++)
                            <svg class="w-4 h-4 {{ $s <= $rating->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                        <span class="text-xs text-gray-500 ml-1">{{ $rating->rating }}/5</span>
                    </div>
                </div>
                @if($rating->review)
                    <div class="mt-3 text-sm text-gray-600 bg-gray-50 rounded-xl p-3 border-l-3 border-l-yellow-400">
                        "{{ $rating->review }}"
                    </div>
                @endif
            </div>
            @endforeach
        </div>
        <div class="mt-5">
            {{ $ratings->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <div class="text-5xl mb-3">⭐</div>
            <div class="text-gray-500 font-medium">No reviews yet</div>
            <div class="text-sm text-gray-400 mt-1">Users will be able to rate your blood bank after using your services</div>
        </div>
    @endif
</x-app-layout>
