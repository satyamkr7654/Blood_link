<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Blood Bank Profile Edit</h1>
        <p class="text-sm text-gray-500 mt-0.5">Update your blood bank profile</p>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    @foreach($errors->all() as $error)<p class="text-sm">• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('blood_bank.profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Blood Bank Name *</label>
                        <input type="text" name="name" value="{{ old('name', $bloodBank->name) }}"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Jaipur Central Blood Bank">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Address *</label>
                        <textarea name="address" rows="3"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Enter full address...">{{ old('address', $bloodBank->address) }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Number *</label>
                            <input type="text" name="contact" value="{{ old('contact', $bloodBank->contact) }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="9876543210">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">License Number</label>
                            <input type="text" name="license_number" value="{{ old('license_number', $bloodBank->license_number) }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="BB/RAJ/2024/001">
                        </div>
                    </div>

                    {{-- Geo Location (optional) --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Latitude <span class="text-gray-400">(Optional)</span></label>
                            <input type="number" step="0.00000001" name="latitude"
                                value="{{ old('latitude', $bloodBank->latitude) }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="26.9124">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Longitude <span class="text-gray-400">(Optional)</span></label>
                            <input type="number" step="0.00000001" name="longitude"
                                value="{{ old('longitude', $bloodBank->longitude) }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="75.7873">
                        </div>
                    </div>

                    @if(!$bloodBank->is_verified)
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl text-sm">
                            ⚠️ Your blood bank is not verified by admin yet. It will be reviewed soon.
                        </div>
                    @else
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                            ✅ Your blood bank is verified.
                        </div>
                    @endif

                    <div class="flex gap-3">
                        <button type="submit"
                            class="flex-1 bg-red-600 text-white py-3 rounded-xl font-medium hover:bg-red-700 transition-colors">
                            Update Profile
                        </button>
                        <a href="{{ route('blood_bank.dashboard') }}"
                            class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-medium hover:bg-gray-200 transition-colors text-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
