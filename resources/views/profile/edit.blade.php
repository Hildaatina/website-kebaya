@extends('layouts.app')

@section('title', 'Edit Profil — Kebaya Modern')

@section('content')
<section class="bg-gradient-to-b from-white to-rose-50 py-20">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-lg p-10 border border-rose-100">
        <h1 class="text-3xl font-[Playfair_Display] text-rose-600 mb-8 text-center">
            ✏️ Edit Profil Saya
        </h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-3 rounded-lg mb-6 text-center">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <hr class="my-6">

            <div>
                <label class="block text-gray-700 font-medium mb-1">Password Baru (Opsional)</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
            </div>

            <div class="text-center pt-6">
                <button type="submit"
                        class="bg-gradient-to-r from-rose-600 to-rose-500 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('profile.show') }}"
                   class="ml-3 text-gray-600 hover:text-rose-600 text-sm font-medium">
                   ← Kembali
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
