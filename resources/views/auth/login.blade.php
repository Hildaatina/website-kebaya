@extends('layouts.app')

@section('title', 'Login — Kebaya Modern')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-b from-rose-50 via-white to-rose-100 py-16 px-6">
    <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-3xl max-w-md w-full p-10 border border-rose-100 relative">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-[Playfair_Display] font-semibold text-rose-600 mb-2">Selamat Datang</h1>
            <p class="text-gray-600 text-sm">Masuk untuk melanjutkan pesanan kebaya Anda.</p>
        </div>

        <!-- Status Session -->
        @if (session('status'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none transition">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none transition">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                    <span class="text-gray-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-rose-600 hover:text-rose-700 font-medium">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white font-semibold py-3 rounded-full shadow-md hover:shadow-lg transition-all duration-300">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        <p class="text-center text-gray-600 text-sm mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-rose-600 font-semibold hover:underline">Daftar Sekarang</a>
        </p>

        <div class="absolute -bottom-10 left-0 right-0 flex justify-center">
            <div class="w-16 h-1 bg-gradient-to-r from-rose-400 to-rose-600 rounded-full"></div>
        </div>
    </div>
</section>
@endsection
