<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Blood Bank Profile Setup</h1>
        <p class="text-sm text-gray-500 mt-0.5">Register your blood bank</p>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    @foreach($errors->all() as $error)<p class="text-sm">• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('blood_bank.profile.store') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Blood Bank Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Jaipur Central Blood Bank">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Address *</label>
                        <textarea name="address" rows="3"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Enter full address...">{{ old('address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Number *</label>
                            <input type="text" name="contact" value="{{ old('contact') }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="9876543210">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">License Number</label>
                            <input type="text" name="license_number" value="{{ old('license_number') }}"
                                class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                                placeholder="BB/RAJ/2024/001">
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full bg-red-600 text-white py-3 rounded-xl font-medium hover:bg-red-700 transition-colors">
                        Submit Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>