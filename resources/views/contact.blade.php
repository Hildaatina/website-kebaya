@extends('layouts.app')

@section('title', 'Kontak Kami — Rumah Jahit Meri')

@section('content')
    <section class="bg-gradient-to-b from-white via-rose-50 to-rose-100 py-20">
        <div class="max-w-6xl mx-auto px-6">
            {{-- HEADER --}}
            <div class="text-center mb-16">
                <h1 class="text-5xl font-[Playfair_Display] text-rose-600 mb-4">
                    Hubungi <span class="text-rose-500">Rumah Jahit Meri</span>
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
                    Kami senang mendengar dari Anda 🌸
                    Silakan hubungi kami untuk pertanyaan, pemesanan, atau kerja sama.
                </p>
            </div>

            {{-- GRID KONTAK --}}
            <div class="grid md:grid-cols-2 gap-10">
                {{-- FORM KONTAK --}}
                <div class="bg-white p-8 rounded-3xl shadow-lg border border-rose-100">
                    <h2 class="text-2xl font-semibold text-rose-700 mb-6">Kirim Pesan</h2>
                    <form action="#" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                            <textarea name="message" rows="5" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 outline-none"></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit"
                                class="bg-gradient-to-r from-rose-600 to-rose-500 text-white font-semibold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition">
                                ✉️ Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- INFO KONTAK --}}
                <div class="flex flex-col justify-center space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-rose-100">
                        <h3 class="text-lg font-semibold text-rose-700 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-map-marker-alt text-rose-500"></i> Alamat Kami
                        </h3>
                        <p class="text-gray-600 text-sm">
                            Sumatra Selatan, Palembang, Banyuasin 3, Pangkalan Balai, Jl. Cahaya Berlian RT 039 RW 008
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-md border border-rose-100">
                        <h3 class="text-lg font-semibold text-rose-700 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-phone text-rose-500"></i> Telepon & WhatsApp
                        </h3>
                        <p class="text-gray-600 text-sm">
                            📞 +62 858-0906-1608
                            <br>💬 WhatsApp: <a href="https://wa.me/6285809061608" target="_blank"
                                class="text-rose-600 hover:underline">+62 812-3456-7890</a>
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-md border border-rose-100">
                        <h3 class="text-lg font-semibold text-rose-700 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-clock text-rose-500"></i> Jam Operasional
                        </h3>
                        <p class="text-gray-600 text-sm">
                            Senin – Jumat: 09.00 - 20.00 WIB
                            <br>Sabtu – Minggu: 10.00 - 18.00 WIB
                        </p>
                    </div>

                    <div class="flex gap-4 mt-4">
                        <a href="https://www.instagram.com/" target="_blank"
                            class="w-10 h-10 flex items-center justify-center bg-rose-100 hover:bg-rose-200 rounded-full text-rose-600 shadow-sm transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/" target="_blank"
                            class="w-10 h-10 flex items-center justify-center bg-rose-100 hover:bg-rose-200 rounded-full text-rose-600 shadow-sm transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="mailto:info@kebayamodern.id"
                            class="w-10 h-10 flex items-center justify-center bg-rose-100 hover:bg-rose-200 rounded-full text-rose-600 shadow-sm transition">
                            <i class="fa-solid fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- MAPS SECTION --}}
            <div class="mt-20">
                <h2 class="text-3xl font-[Playfair_Display] text-rose-700 text-center mb-6">
                    Temukan Kami di Peta
                </h2>
                <p class="text-center text-gray-600 mb-10">
                    Kunjungi showroom kami dan rasakan keanggunan kebaya secara langsung 💃
                </p>
                <div class="rounded-3xl overflow-hidden shadow-lg border border-rose-200">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127518.21114300258!2d104.50209200000001!3d-2.911253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b7d4e5f8b60a7%3A0xb71e37ef33c2389f!2sPangkalan%20Balai%2C%20Banyuasin%2C%20Sumatera%20Selatan!5e0!3m2!1sid!2sid!4v1731234567890!5m2!1sid!2sid"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection