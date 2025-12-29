@extends('layouts.app')

@section('title', 'Tentang Kami — Rumah Jahit Meri')

@section('content')
    <section class="relative bg-gradient-to-b from-white via-rose-50 to-rose-100 overflow-hidden">
        {{-- HERO SECTION --}}
        <div class="relative text-center py-24 px-6">
            <div
                class="absolute inset-0 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/marble-pattern.png')] opacity-10 bg-cover bg-center">
            </div>
            <div class="relative z-10">
                <h1 class="text-5xl md:text-6xl font-[Playfair_Display] text-rose-700 mb-4">
                    Tentang <span class="text-rose-500">Rumah Jahit Meri</span>
                </h1>
                <p class="text-gray-600 max-w-3xl mx-auto text-lg leading-relaxed">
                    Elegansi, keanggunan, dan kepercayaan telah menjadi identitas kami selama bertahun-tahun.
                    <br> Kami hadir untuk mempersembahkan kebaya terbaik bagi wanita Indonesia.
                </p>
            </div>
        </div>

        {{-- COMPANY STORY --}}
        <div class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <img src="{{ asset('storage/assets/2.jpg') }}" alt="Rumah Jahit Meri Showroom"
                    class="rounded-3xl shadow-2xl border-4 border-white object-cover">
                <div
                    class="absolute -bottom-6 -right-6 bg-gradient-to-r from-rose-600 to-rose-400 text-white px-6 py-3 rounded-2xl shadow-lg">
                    <p class="font-semibold text-lg">Sejak 2015</p>
                    <p class="text-sm opacity-90">Menginspirasi Keanggunan</p>
                </div>
            </div>

            <div>
                <h2 class="text-3xl font-[Playfair_Display] text-rose-700 mb-4">Kisah Kami</h2>
                <p class="text-gray-700 leading-relaxed mb-5">
                    <strong>Rumah Jahit Meri</strong> lahir dari semangat untuk mempertahankan budaya Indonesia dengan
                    sentuhan gaya masa kini.
                    Berdiri sejak <strong>tahun 2015</strong>, kami telah membantu ribuan wanita tampil percaya diri di
                    setiap momen penting — dari wisuda, lamaran, hingga pernikahan.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Dengan tim desainer berpengalaman dan pengrajin berbakat, kami menggabungkan tradisi dan inovasi untuk
                    menciptakan karya kebaya yang timeless namun tetap modern.
                    Setiap potongan kebaya kami dibuat dengan <em>detail dan cinta</em> untuk mempercantik keanggunan wanita
                    Indonesia.
                </p>
            </div>
        </div>

        {{-- VALUES SECTION --}}
        <div class="bg-white py-20 border-y border-rose-100">
            <div class="max-w-6xl mx-auto px-6 text-center">
                <h2 class="text-3xl font-[Playfair_Display] text-rose-700 mb-12">Nilai & Keunggulan Kami</h2>

                {{-- 🔹 Ganti grid jadi 2 kolom, lebih proporsional --}}
                <div class="grid md:grid-cols-2 gap-10">

                    {{-- 1️⃣ Kualitas & Kepercayaan --}}
                    <div
                        class="bg-gradient-to-b from-rose-50 to-white p-10 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-rose-100">
                        <div
                            class="bg-rose-100 w-20 h-20 flex items-center justify-center rounded-full mx-auto mb-6 shadow-sm">
                            <i class="fa-solid fa-heart text-rose-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-rose-700 mb-4">Kualitas & Kepercayaan</h3>
                        <p class="text-gray-600 leading-relaxed text-base">
                            Setiap kebaya dibuat dari bahan terbaik dan melewati proses kontrol kualitas ketat.
                            Kami dipercaya oleh lebih dari <strong>10.000 pelanggan</strong> di seluruh Indonesia.
                        </p>
                    </div>

                    {{-- 2️⃣ Desain Custom Eksklusif --}}
                    <div
                        class="bg-gradient-to-b from-rose-50 to-white p-10 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-rose-100">
                        <div
                            class="bg-rose-100 w-20 h-20 flex items-center justify-center rounded-full mx-auto mb-6 shadow-sm">
                            <i class="fa-solid fa-scissors text-rose-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-rose-700 mb-4">Desain Custom Eksklusif</h3>
                        <p class="text-gray-600 leading-relaxed text-base">
                            Kami menawarkan layanan <em>custom design</em> agar pelanggan dapat menciptakan kebaya impian
                            sesuai ukuran, warna, dan bahan favorit.
                        </p>
                    </div>

                </div>
            </div>
        </div>


        {{-- CTA --}}
        <div class="bg-gradient-to-r from-rose-600 to-rose-500 py-16 text-center text-white">
            <h3 class="text-3xl font-[Playfair_Display] mb-4">Temukan Keanggunanmu Bersama Kami</h3>
            <p class="text-rose-100 mb-8">Jadikan momen spesialmu lebih berkesan dengan kebaya terbaik dari kami 💖</p>
            <a href="{{ route('koleksi.index') }}"
                class="bg-white text-rose-600 font-semibold px-8 py-3 rounded-full shadow-md hover:bg-rose-50 transition">
                ✨ Lihat Koleksi Kami
            </a>
        </div>
    </section>
@endsection