@extends('layouts.app')

@section('title', 'Rumah Jahit Meri — Elegansi Tradisi Indonesia Sejak 1995')

@section('content')
    {{-- 🌸 HERO SECTION --}}
    <section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
        <img src="{{ asset('storage/assets/1.jpg') }}"
             class="absolute inset-0 w-full h-full object-cover brightness-50" alt="Rumah Jahit Meri">
        <div class="relative text-center text-white z-10 px-4 overflow-x-hidden" data-aos="zoom-in" data-aos-duration="1000">
            <h1 class="text-5xl md:text-7xl font-[Playfair_Display] font-semibold mb-6 leading-tight">
                <span class="text-rose-200">30 Tahun</span> Keanggunan  
                <br> dalam Balutan Kebaya
            </h1>
            <p class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto mb-8">
                Sejak 1995, <strong>Rumah Jahit Meri</strong> menjadi simbol elegansi dan kepercayaan bagi wanita Indonesia.  
                Setiap kebaya kami dibuat dengan hati dan dedikasi.
            </p>
            <a href="#koleksi"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white px-10 py-4 rounded-full text-lg font-medium shadow-lg hover:shadow-rose-400/40 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14m-7-7v14"/>
                </svg>
                Jelajahi Koleksi
            </a>
        </div>
    </section>

    {{-- 💫 BRAND CREDIBILITY --}}
    <section class="bg-rose-50 py-16 border-y border-rose-100 overflow-x-hidden">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 text-center gap-8">
            @foreach ([
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l3 3"/>', 'value' => '30+', 'label' => 'Tahun Pengalaman'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7h18M3 12h18M3 17h18"/>', 'value' => '5000+', 'label' => 'Klien Terpercaya'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>', 'value' => '300+', 'label' => 'Desain Eksklusif'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c1.5 0 3 .5 4 1.5s1.5 2.5 1.5 4v3H6v-3c0-1.5.5-3 1.5-4S10.5 8 12 8z"/>', 'value' => '100%', 'label' => 'Kepuasan Pelanggan'],
            ] as $index => $item)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-rose-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        {!! $item['icon'] !!}
                    </svg>
                    <h3 class="text-4xl font-bold text-rose-600 mb-2">{{ $item['value'] }}</h3>
                    <p class="text-gray-600 font-medium">{{ $item['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 👗 KOLEKSI EKSKLUSIF --}}
<section id="koleksi" class="relative bg-gradient-to-b from-white to-rose-50 py-24 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-4xl md:text-5xl font-[Playfair_Display] text-rose-600 mb-4 tracking-tight" data-aos="fade-up">
            Koleksi Eksklusif Kami
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto mb-14 text-lg" data-aos="fade-up" data-aos-delay="100">
            Perpaduan antara tradisi dan keanggunan modern.  
            Setiap koleksi kami diciptakan dengan detail presisi dan bahan premium berkualitas tinggi.
        </p>

        <div class="grid md:grid-cols-3 gap-10 overflow-hidden">
            @foreach ($products as $index => $product)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}" 
                    class="relative group rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-700 border border-rose-100 hover:border-rose-200">
                    
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-80 object-cover transform group-hover:scale-105 transition-transform duration-700">
                    </div>

                    <div class="p-8 text-center">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                        <p class="text-rose-600 font-medium text-lg mb-4">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <a href="{{ route('koleksi.index', $product->id) }}"
                           class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white px-6 py-3 rounded-full font-medium shadow-md hover:shadow-xl transition duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14m-7-7v14"/>
                            </svg>
                            <span>Lihat Detail</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>



    {{-- 🌿 TENTANG KAMI --}}
    <section id="tentang" class="bg-gradient-to-r from-rose-50 to-rose-100 py-24 overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-bold text-rose-600 font-[Playfair_Display] mb-6">Cerita Kami</h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Berdiri sejak <strong>1995</strong>, <em>Rumah Jahit Meri</em> telah menjadi pelopor dalam dunia busana tradisional Indonesia.
                    Kami berkomitmen untuk melestarikan keindahan kebaya melalui sentuhan modern,
                    dengan tetap menjaga nilai-nilai warisan budaya yang tak lekang oleh waktu.
                </p>
                <p class="text-gray-600 text-lg mb-6">
                    Tim desainer kami telah bekerja sama dengan ratusan klien, mulai dari selebriti, desainer nasional,
                    hingga calon pengantin di seluruh Indonesia. Kami percaya, setiap jahitan adalah bentuk cinta dan dedikasi.
                </p>
                <a href="#kontak"
                   class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-8 py-3 rounded-full shadow-md font-medium transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M3 14h18"/>
                    </svg>
                    Hubungi Kami
                </a>
            </div>

            <div class="relative overflow-hidden" data-aos="fade-left">
                <div class="rounded-3xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('storage/assets/3.jpg') }}" alt="Tentang Kami" class="object-cover w-full h-full">
                </div>
                <div class="absolute bottom-0 left-0 bg-white shadow-xl rounded-2xl p-4 flex items-center gap-3 translate-x-4 translate-y-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4l4 8H8l4-8zm0 8v8"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-gray-700">Keanggunan Asli Indonesia</p>
                        <p class="text-gray-500 text-sm">30 Tahun Pengalaman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ⭐ TESTIMONI --}}
    <section class="py-24 bg-white overflow-x-hidden">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-[Playfair_Display] text-rose-600 mb-8" data-aos="fade-up">Apa Kata Pelanggan Kami</h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach ([
                    ['name' => 'Rani Prameswari', 'text' => 'Kebaya-nya luar biasa indah! Setiap detailnya terlihat eksklusif. Saya pakai di acara pernikahan dan semua kagum.'],
                    ['name' => 'Desy Ratnasari', 'text' => 'Sudah langganan sejak 10 tahun lalu, tidak pernah mengecewakan. Jahitan rapi dan pelayanan luar biasa ramah.'],
                    ['name' => 'Citra Ayu Lestari', 'text' => 'Rumah Jahit Meri benar-benar tahu cara memadukan elegan dan nyaman. Saya merasa seperti ratu!'],
                ] as $index => $testi)
                    <div class="bg-rose-50 p-8 rounded-2xl shadow-sm hover:shadow-md transition duration-300" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 11h3v10H9V11zm3 0h3v10h-3V11zM12 4.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        </svg>
                        <p class="text-gray-700 italic mb-4">“{{ $testi['text'] }}”</p>
                        <h4 class="text-rose-600 font-semibold">{{ $testi['name'] }}</h4>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 💌 KONTAK --}}
    <section id="kontak" class="text-center bg-rose-600 text-white py-24 overflow-x-hidden" data-aos="fade-up">
        <h2 class="text-4xl font-[Playfair_Display] mb-4">Tertarik untuk Custom Kebaya?</h2>
        <p class="text-rose-100 mb-8 text-lg">Hubungi tim kami untuk konsultasi desain dan jadwal fitting eksklusif.</p>
        <a href="https://wa.me/6285809061608" target="_blank"
           class="inline-flex items-center gap-2 bg-white text-rose-600 px-10 py-4 rounded-full text-lg font-semibold hover:bg-rose-100 transition-all duration-300">
           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M22 4.92v14.16a2 2 0 01-2.29 1.98A18.95 18.95 0 013 12 18.95 18.95 0 0119.71 2.1a2 2 0 012.29 1.97z"/>
           </svg>
           Chat via WhatsApp Sekarang
        </a>
    </section>
@endsection
