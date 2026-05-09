<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Announcements</h1>
        <p class="text-sm text-gray-500 mt-0.5">Broadcast messages to all users and blood banks</p>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Create Form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <h3 class="font-bold text-gray-800 mb-4 text-lg">New Announcement</h3>
                <form action="{{ route('admin.announcements.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" required class="w-full rounded-xl border-gray-200 focus:border-red-500 focus:ring-red-500/20" placeholder="E.g. Blood Shortage Alert">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea name="message" required rows="4" class="w-full rounded-xl border-gray-200 focus:border-red-500 focus:ring-red-500/20" placeholder="Type your message here..."></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="w-full rounded-xl border-gray-200 focus:border-red-500 focus:ring-red-500/20">
                            <option value="info">General Info (Blue)</option>
                            <option value="emergency">Emergency Broadcast (Red)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-red-700 transition">
                        Publish Announcement
                    </button>
                </form>
            </div>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2 flex flex-col gap-4">
            @forelse($announcements as $announcement)
                <div class="bg-white rounded-2xl shadow-sm border {{ $announcement->is_active ? 'border-l-4 border-l-red-500' : 'border-gray-100 opacity-75' }} p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="font-bold text-gray-900 text-lg">{{ $announcement->title }}</h3>
                                @if($announcement->type === 'emergency')
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-lg border border-red-200 uppercase tracking-wide">Emergency</span>
                                @else
                                    <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-lg border border-blue-200 uppercase tracking-wide">Info</span>
                                @endif

                                @if(!$announcement->is_active)
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-lg border border-gray-200">Inactive</span>
                                @endif
                            </div>
                            <p class="text-gray-600 text-sm whitespace-pre-line">{{ $announcement->message }}</p>
                            <div class="text-xs text-gray-400 mt-4 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Published on {{ $announcement->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <form action="{{ route('admin.announcements.toggle', $announcement->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-center px-4 py-2 {{ $announcement->is_active ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border border-yellow-200' : 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-200' }} rounded-xl text-sm font-medium transition">
                                    {{ $announcement->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete karna hai?')" class="w-full text-center px-4 py-2 bg-gray-50 text-red-600 hover:bg-red-50 border border-gray-200 hover:border-red-200 rounded-xl text-sm font-medium transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-100 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">No Announcements Yet</h3>
                    <p class="text-sm text-gray-500 mt-1">Create your first broadcast message using the form.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
