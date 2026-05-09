<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BloodLink — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { min-height: 100vh; }
        .nav-link { transition: all 0.2s; }
        .nav-link:hover { transform: translateX(4px); }
    </style>
</head>
<script>
    // FIX: Wrapped inside DOMContentLoaded - previously ran before Echo was available
    document.addEventListener('DOMContentLoaded', function () {

        // Notification toggle
        window.toggleNotifications = function () {
            const dropdown = document.getElementById('notification-dropdown');
            dropdown.classList.toggle('hidden');
        };

        // Close when clicked outside
        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('notification-wrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('notification-dropdown').classList.add('hidden');
            }
        });

        // Clear notifications
        window.clearNotifications = function () {
            document.getElementById('notification-list').innerHTML =
                '<div id="no-notifications" class="px-4 py-8 text-center text-gray-400 text-sm">No notifications yet</div>';
            document.getElementById('notification-badge').classList.add('hidden');
            notificationCount = 0;
        };

        let notificationCount = 0;

        // FIX: Echo listener - previously checked before Echo finished loading
        // Ab DOMContentLoaded ke baad check hoga — app.js load ho chuka hoga
        if (typeof window.Echo !== 'undefined') {
            window.Echo.channel('blood-requests')
                .listen('.new.request', (data) => {
                    addNotification(data);
                });
        } else {
            console.warn('BloodLink: Laravel Echo failed to load. Please check Pusher keys.');
        }

        function addNotification(data) {
            notificationCount++;

            // Badge update
            const badge = document.getElementById('notification-badge');
            badge.textContent = notificationCount;
            badge.classList.remove('hidden');
            badge.classList.add('flex');

            // Remove empty state
            const noNotif = document.getElementById('no-notifications');
            if (noNotif) noNotif.remove();

            // Urgency colors
            const urgencyColors = {
                'emergency': { bg: 'bg-red-50', border: 'border-red-200', badge: 'bg-red-100 text-red-700', icon: '🚨' },
                'urgent':    { bg: 'bg-yellow-50', border: 'border-yellow-200', badge: 'bg-yellow-100 text-yellow-700', icon: '⚠️' },
                'planned':   { bg: 'bg-blue-50', border: 'border-blue-200', badge: 'bg-blue-100 text-blue-700', icon: '📅' },
            };
            const c = urgencyColors[data.urgency_level] || urgencyColors['planned'];

            // Notification item
            const item = document.createElement('div');
            item.className = `px-4 py-3 border-b border-gray-50 ${c.bg} border-l-4 ${c.border}`;
            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="font-bold text-sm text-red-600">${data.required_group}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-medium px-2 py-0.5 rounded-full ${c.badge}">
                                ${c.icon} ${data.urgency_level.charAt(0).toUpperCase() + data.urgency_level.slice(1)}
                            </span>
                        </div>
                        <div class="text-sm font-medium text-gray-800">
                            ${data.required_group} blood needed
                        </div>
                        <div class="text-xs text-gray-500 mt-0.5">By: ${data.user_name}</div>
                        ${data.notes ? `<div class="text-xs text-gray-400 mt-0.5 truncate">${data.notes}</div>` : ''}
                        <div class="text-xs text-gray-400 mt-1">${data.created_at}</div>
                    </div>
                </div>
            `;

            const list = document.getElementById('notification-list');
            list.insertBefore(item, list.firstChild);

            // Browser notification
            if (Notification.permission === 'granted') {
                new Notification('🩸 BloodLink Alert', {
                    body: `${data.urgency_level.toUpperCase()}: ${data.required_group} blood needed by ${data.user_name}`,
                    icon: '/favicon.ico'
                });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission();
            }
        }

    }); // end DOMContentLoaded
</script>

<body class="bg-gray-50 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col fixed h-full z-10">

        <!-- Logo -->
        <div class="px-6 py-5 border-b border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-red-600 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-white text-lg leading-none">BloodLink</div>
                    <div class="text-xs text-gray-400">Management System</div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="px-6 py-4 border-b border-gray-700">
            <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Logged in as</div>
            <div class="font-medium text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs text-red-400 capitalize mt-0.5">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 overflow-y-auto">

            @if(auth()->user()->role === 'admin')
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-2 px-2">Admin Panel</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.blood_banks.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.blood_banks.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Blood Banks
            </a>
            <a href="{{ route('admin.requests.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.requests.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Blood Requests
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.users.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users Management
            </a>
            <a href="{{ route('admin.reports.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.reports.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Reports & Analytics
            </a>
            <a href="{{ route('admin.events.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.events.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Events Management
            </a>
            <a href="{{ route('admin.stock.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.stock.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Blood Stock Overview
            </a>
            <a href="{{ route('admin.announcements.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('admin.announcements.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                Announcements
            </a>
            @endif

            @if(auth()->user()->role === 'blood_bank')
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-2 px-2">Blood Bank</div>
            <a href="{{ route('blood_bank.dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.dashboard') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('blood_bank.stock.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.stock.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Blood Stock
            </a>
            <a href="{{ route('blood_bank.events.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.events.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Events
            </a>
            <a href="{{ route('blood_bank.requests.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.requests.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Blood Requests
            </a>
            <a href="{{ route('blood_bank.transfers.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.transfers.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                Transfers
            </a>
            <a href="{{ route('blood_bank.analytics.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.analytics.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analytics
            </a>
            <a href="{{ route('blood_bank.records.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.records.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Digital Records
            </a>
            <a href="{{ route('blood_bank.ratings.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('blood_bank.ratings.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                Ratings
            </a>
            @endif

            @if(auth()->user()->role === 'user')
            <div class="text-xs text-gray-500 uppercase tracking-wider mb-2 px-2">User Panel</div>
            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('dashboard') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('user.search') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('user.search*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Search Blood
            </a>
            <a href="{{ route('user.events.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('user.events*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Donation Camps
            </a>
            <a href="{{ route('user.requests.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('user.requests*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                My Requests
            </a>
            <a href="{{ route('user.donor.index') }}"
               class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-sm
               {{ request()->routeIs('user.donor.*') ? 'bg-red-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                Donor Hub
            </a>
            @endif

        </nav>

        <!-- Logout -->
        <div class="px-4 py-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-300 hover:bg-red-600 hover:text-white transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 ml-64">

<!-- Top Header -->
<header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
    <div class="flex items-center justify-between">
        <div>
            @isset($header)
                {{ $header }}
            @endisset
        </div>
        <div class="flex items-center gap-4">
            @isset($headerRight)
                {{ $headerRight }}
            @endisset

            {{-- Notification Bell --}}
            <div class="relative" id="notification-wrapper">
                <button id="notification-btn"
                    onclick="toggleNotifications()"
                    class="relative w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center hover:bg-gray-200 transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span id="notification-badge"
                        class="absolute -top-1 -right-1 w-5 h-5 bg-red-600 text-white text-xs font-bold rounded-full items-center justify-center hidden">
                        0
                    </span>
                </button>

                {{-- Dropdown --}}
                <div id="notification-dropdown"
                    class="hidden absolute right-0 top-12 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                        <span class="font-semibold text-gray-800">Notifications</span>
                        <button onclick="clearNotifications()" class="text-xs text-red-600 hover:underline">Clear all</button>
                    </div>
                    <div id="notification-list" class="max-h-80 overflow-y-auto">
                        <div id="no-notifications" class="px-4 py-8 text-center text-gray-400 text-sm">
                            No notifications yet
                        </div>
                    </div>
                </div>
            </div>

            {{-- User --}}
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center">
                    <span class="text-red-600 font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
                <span class="text-sm text-gray-600 font-medium">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>
</header>

        <!-- Page Content -->
            <main class="p-6 md:p-8 max-w-7xl mx-auto">
                @php
                    // Fetch active announcements (you can cache this in a real app)
                    $activeAnnouncements = \App\Models\Announcement::where('is_active', true)->latest()->get();
                @endphp

                @if($activeAnnouncements->count() > 0)
                    <div class="mb-6 space-y-3">
                        @foreach($activeAnnouncements as $announcement)
                            <div class="rounded-xl p-4 flex items-start gap-3 shadow-sm border {{ $announcement->type === 'emergency' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-blue-50 border-blue-200 text-blue-900' }}">
                                <div class="mt-0.5">
                                    @if($announcement->type === 'emergency')
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    @else
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold {{ $announcement->type === 'emergency' ? 'text-red-800' : 'text-blue-800' }}">{{ $announcement->title }}</h4>
                                    <p class="text-sm mt-1 {{ $announcement->type === 'emergency' ? 'text-red-700' : 'text-blue-700' }}">{{ $announcement->message }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{ $slot }}
            </main>

    </div>
</div>

@stack('scripts')
</body>
</html>