@extends('layouts.app')

@section('title', 'Daftar Akun — Kebaya Modern')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-rose-50 via-white to-rose-100 flex items-center justify-center py-16 px-6 relative overflow-hidden">

    {{-- Efek Lingkaran Dekoratif --}}
    <div class="absolute -top-20 -right-20 w-60 h-60 bg-rose-100 rounded-full blur-3xl opacity-40"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-rose-200 rounded-full blur-3xl opacity-30"></div>

    <div class="bg-white/80 backdrop-blur-md border border-rose-100 rounded-3xl shadow-2xl w-full max-w-lg p-10 relative z-10">

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-[Playfair_Display] text-rose-600 mb-2">Daftar Akun</h1>
            <p class="text-gray-500 text-sm">Bergabunglah dengan <span class="text-rose-500 font-semibold">Kebaya Modern</span> untuk tampil elegan 💫</p>
        </div>

        {{-- FORM REGISTER --}}
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none">
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
            </div>

            {{-- Tombol --}}
            <div class="pt-4 flex flex-col items-center space-y-3">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-rose-600 to-rose-500 text-white font-semibold rounded-full py-2.5 shadow-md hover:shadow-lg hover:scale-[1.02] transition-all duration-300">
                    ✨ Daftar Sekarang
                </button>

                <p class="text-sm text-gray-600 mt-2">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-rose-600 font-medium hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </form>
    </div>
</section>
@endsection
