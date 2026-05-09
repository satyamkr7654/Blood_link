<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-red-600">Users</a>
                    <span>/</span>
                    <span>Profile</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors">
                Back to Users
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Profile Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center">
            <div class="w-24 h-24 rounded-full flex items-center justify-center text-3xl font-bold mb-4 {{ $user->is_blocked ? 'bg-gray-200 text-gray-500' : 'bg-red-100 text-red-600' }}">
                {{ substr($user->name, 0, 1) }}
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-sm text-gray-500 mb-4">{{ $user->email }}</p>
            
            <div class="flex gap-2 mb-6">
                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium">
                    Role: {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                </span>
                @if($user->blood_group)
                    <span class="px-3 py-1 bg-red-50 text-red-700 rounded-lg text-sm font-bold border border-red-100">
                        {{ $user->blood_group }}
                    </span>
                @endif
            </div>

            @if($user->id !== auth()->id() && $user->role !== 'admin')
            <div class="w-full flex flex-col gap-3">
                <form action="{{ route('admin.users.change_role', $user->id) }}" method="POST" class="w-full flex gap-2">
                    @csrf
                    <select name="role" class="flex-1 rounded-xl border-gray-200 text-sm focus:border-red-500 focus:ring-red-500/20">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="blood_bank" {{ $user->role === 'blood_bank' ? 'selected' : '' }}>Blood Bank</option>
                    </select>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-900 transition">Update Role</button>
                </form>

                <form action="{{ route('admin.users.toggle_block', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 rounded-xl text-sm font-medium border {{ $user->is_blocked ? 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100' : 'bg-red-50 text-red-700 border-red-200 hover:bg-red-100' }} transition">
                        {{ $user->is_blocked ? 'Unblock User' : 'Block User' }}
                    </button>
                </form>
            </div>
            @endif
        </div>

        {{-- Details & Activity --}}
        <div class="md:col-span-2 flex flex-col gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Account Details</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Phone Number</div>
                        <div class="font-medium text-gray-900">{{ $user->phone ?: 'Not provided' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Joined Date</div>
                        <div class="font-medium text-gray-900">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Account Status</div>
                        <div>
                            @if($user->is_blocked)
                                <span class="text-red-600 font-medium">Blocked</span>
                            @else
                                <span class="text-green-600 font-medium">Active</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Location</div>
                        <div class="font-medium text-gray-900">
                            @if($user->latitude && $user->longitude)
                                {{ $user->latitude }}, {{ $user->longitude }}
                            @else
                                Not provided
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($user->role === 'blood_bank' && $user->bloodBank)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Blood Bank Profile</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Bank Name</div>
                            <div class="font-medium text-gray-900">{{ $user->bloodBank->name }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Verification Status</div>
                            <div class="font-medium {{ $user->bloodBank->is_verified ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $user->bloodBank->is_verified ? 'Verified' : 'Pending Verification' }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Blood Requests</h3>
                @if($user->bloodRequests->count() > 0)
                    <div class="space-y-3">
                        @foreach($user->bloodRequests as $req)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                                <div>
                                    <span class="font-bold text-red-600 mr-2">{{ $req->required_group }}</span>
                                    <span class="text-sm text-gray-600">Urgency: {{ ucfirst($req->urgency_level) }}</span>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs font-medium {{ $req->status == 'fulfilled' ? 'text-green-600' : ($req->status == 'cancelled' ? 'text-gray-500' : 'text-yellow-600') }}">
                                        {{ ucfirst($req->status) }}
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $req->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No blood requests made by this user.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
