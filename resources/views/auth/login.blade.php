<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink — Login</title>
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
                    Every Drop<br>
                    <span class="text-red-500">Saves A Life</span>
                </h1>
                <p class="text-gray-400 leading-relaxed mb-10">
                    Connect blood donors with those in need. Real-time tracking, instant notifications, life-saving technology.
                </p>

                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <div class="text-2xl font-bold text-white">500+</div>
                        <div class="text-gray-500 text-sm mt-1">Blood Banks</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">10K+</div>
                        <div class="text-gray-500 text-sm mt-1">Donors</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">50K+</div>
                        <div class="text-gray-500 text-sm mt-1">Lives Saved</div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-gray-600 text-xs">
                © 2026 BloodLink. All rights reserved.
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="w-1/2 p-12 flex flex-col justify-center">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Welcome Back!</h2>
                <p class="text-gray-500 mt-2">Sign in to your account to continue</p>
            </div>

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="you@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-red-600 hover:underline">Forgot password?</a>
                        @endif
                    </div>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent bg-gray-50 focus:bg-white transition-all"
                        placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                </div>

                <button type="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Sign In
                </button>

                <p class="text-center text-sm text-gray-500 pt-2">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-red-600 font-semibold hover:underline">Create one</a>
                </p>
            </form>
        </div>

    </div>

</body>
</html>