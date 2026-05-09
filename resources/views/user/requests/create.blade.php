<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('user.requests.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Create Blood Request</h1>
                <p class="text-sm text-gray-500 mt-0.5">Raise an emergency or planned request</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    @foreach($errors->all() as $error)<p class="text-sm">• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('user.requests.store') }}">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Required Blood Group *</label>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach($groups as $g)
                            <label class="cursor-pointer">
                                <input type="radio" name="required_group" value="{{ $g }}" class="sr-only peer" {{ old('required_group') == $g ? 'checked' : '' }}>
                                <div class="text-center py-3 border-2 border-gray-200 rounded-xl font-bold text-gray-600
                                    peer-checked:border-red-600 peer-checked:bg-red-600 peer-checked:text-white
                                    hover:border-red-300 transition-all">
                                    {{ $g }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Urgency Level *</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="urgency_level" value="emergency" class="sr-only peer" {{ old('urgency_level') == 'emergency' ? 'checked' : '' }}>
                                <div class="text-center py-3 px-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-600
                                    peer-checked:border-red-600 peer-checked:bg-red-50 peer-checked:text-red-700
                                    hover:border-red-300 transition-all">
                                    🚨 Emergency
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="urgency_level" value="urgent" class="sr-only peer" {{ old('urgency_level') == 'urgent' ? 'checked' : '' }}>
                                <div class="text-center py-3 px-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-600
                                    peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:text-yellow-700
                                    hover:border-yellow-300 transition-all">
                                    ⚠️ Urgent
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="urgency_level" value="planned" class="sr-only peer" checked>
                                <div class="text-center py-3 px-2 border-2 border-gray-200 rounded-xl text-sm font-medium text-gray-600
                                    peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700
                                    hover:border-blue-300 transition-all">
                                    📅 Planned
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes (Optional)</label>
                        <textarea name="notes" rows="3"
                            class="w-full border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500"
                            placeholder="Hospital name, patient details, ward number...">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-red-600 text-white py-3 rounded-xl font-medium hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>