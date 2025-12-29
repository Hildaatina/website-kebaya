@extends('layouts.app')

@section('title', 'Profil Saya — Rumah Jahit Meri')

@section('content')
<section class="bg-gradient-to-b from-white via-rose-50 to-rose-100 py-20">
    <div class="max-w-5xl mx-auto px-6">
        {{-- HEADER --}}
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-[Playfair_Display] text-rose-600 mb-4">
                Profil <span class="text-rose-500">Saya</span>
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Lihat dan kelola informasi akun Anda di sini.  
                Pastikan data selalu up-to-date ✨
            </p>
        </div>

        {{-- PROFIL CARD --}}
        <div class="bg-white rounded-3xl shadow-lg border border-rose-100 p-8 md:p-10">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                {{-- FOTO PROFIL --}}
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-rose-200 shadow-md overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fce7f3&color=9f1239"
                             alt="Foto Profil"
                             class="w-full h-full object-cover">
                    </div>
                    <p class="mt-3 text-gray-700 font-semibold text-center">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                </div>

                {{-- INFORMASI AKUN --}}
                <div class="flex-1 w-full">
                    <h2 class="text-xl font-semibold text-rose-700 mb-4 border-b pb-2 border-rose-100">Informasi Akun</h2>
                    <div class="grid md:grid-cols-2 gap-6 text-sm text-gray-700">
                        <div>
                            <p class="text-gray-500">Nama Lengkap</p>
                            <p class="font-medium text-gray-800">{{ Auth::user()->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Email</p>
                            <p class="font-medium text-gray-800">{{ Auth::user()->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Tanggal Bergabung</p>
                            <p class="font-medium text-gray-800">
                                {{ Auth::user()->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500">Status Verifikasi</p>
                            @if(Auth::user()->email_verified_at)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    ✅ Terverifikasi
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    ⚠️ Belum diverifikasi
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- ALAMAT UTAMA --}}
                    <div class="mt-10">
                        <h3 class="text-lg font-semibold text-rose-700 mb-3 border-b border-rose-100 pb-2">Alamat Utama</h3>
                        @if(Auth::user()->primaryAddress)
                            <div class="bg-rose-50 border border-rose-100 rounded-2xl p-5 text-sm text-gray-700">
                                <p>{{ Auth::user()->primaryAddress->detail }}</p>
                                <p class="text-gray-500 mt-1">
                                    {{ Auth::user()->primaryAddress->city ?? '' }},
                                    {{ Auth::user()->primaryAddress->province ?? '' }}
                                </p>
                            </div>
                        @else
                            <p class="text-gray-500 italic">Belum ada alamat utama yang ditambahkan.</p>
                        @endif
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-6 py-2.5 rounded-full font-semibold shadow hover:shadow-lg transition">
                           ✏️ Edit Profil
                        </a>

                        <a href="{{ route('cart.orders') }}"
                           class="inline-flex items-center gap-2 bg-white border border-rose-400 text-rose-600 px-6 py-2.5 rounded-full font-semibold hover:bg-rose-50 transition">
                           🛍 Lihat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- OPSIONAL: ALAMAT LAIN --}}
        @if(Auth::user()->addresses->count() > 1)
            <div class="mt-14">
                <h3 class="text-2xl font-[Playfair_Display] text-rose-700 mb-6 text-center">Alamat Lain</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach(Auth::user()->addresses as $address)
                        @continue($address->is_primary)
                        <div class="bg-white border border-rose-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition text-sm text-gray-700">
                            <p>{{ $address->detail }}</p>
                            <p class="text-gray-500 mt-1">
                                {{ $address->city ?? '' }}, {{ $address->province ?? '' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
