<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink — Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden flex min-h-[600px]">

        {{-- Left Panel --}}
        <div class="w-1/2 bg-gray-900 p-12 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-64 h-64 bg-red-600 rounded-full opacity-10"></div>
            <div class="absolute -bottom-16 -left-16 w-64 h-64 bg-red-600 rounded-full opacity-10"></div>

            {{-- Logo --}}
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C12 2 4 9 4 14a8 8 0 0016 0C20 9 12 2 12 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-white font-bold text-xl leading-none">BloodLink</div>
                    <div class="text-gray-400 text-xs">Management System</div>
                </div>
            </div>

            {{-- Middle --}}
            <div class="relative z-10">
                <h1 class="text-4xl font-bold text-white leading-tight mb-4">
                    Become<br>
                    <span class="text-red-500">A Life Saver</span>
                </h1>
                <p class="text-gray-400 leading-relaxed mb-8">
                    Join BloodLink and be part of a community dedicated to saving lives through blood donation.
                </p>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-300 text-sm">Real-time blood availability tracking</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-300 text-sm">Find nearest blood banks on map</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-300 text-sm">Send emergency blood requests instantly</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-gray-600 text-xs">
                © 2026 BloodLink. All rights reserved.
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="w-1/2 p-12 flex flex-col justify-center overflow-y-auto">
            <div class="mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Create Account</h2>
                <p class="text-gray-500 mt-2">Join the BloodLink community today</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="Your full name">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                    {{-- Role Selection --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Register as</label>
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="role" value="user" {{ old('role', 'user') == 'user' ? 'checked' : '' }} class="accent-red-600">
                                <span class="text-gray-700">User</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="role" value="blood_bank" {{ old('role') == 'blood_bank' ? 'checked' : '' }} class="accent-red-600">
                                <span class="text-gray-700">Blood Bank</span>
                            </label>
                        </div>
                        @error('role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="you@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Blood Group --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Blood Group</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                        <label class="cursor-pointer">
                            <input type="radio" name="blood_group" value="{{ $g }}"
                                {{ old('blood_group') == $g ? 'checked' : '' }}
                                class="sr-only peer">
                            <div class="text-center py-2.5 border-2 border-gray-200 rounded-xl text-sm font-bold text-gray-600
                                peer-checked:border-red-600 peer-checked:bg-red-600 peer-checked:text-white
                                hover:border-red-300 transition-all">
                                {{ $g }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="Minimum 8 characters">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="Repeat your password">
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors flex items-center justify-center gap-2 mt-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Create Account
                </button>

                <p class="text-center text-sm text-gray-500 pt-1">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline">Sign in</a>
                </p>
            </form>
        </div>

    </div>

</body>
</html>