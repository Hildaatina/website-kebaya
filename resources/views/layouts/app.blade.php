<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rumah Jahit Meri')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Alpine.js --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    {{-- Font Awesome (optional) --}}
    <script src="https://kit.fontawesome.com/a2e0d6b9b4.js" crossorigin="anonymous"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">
</head>

<body
    class="bg-gradient-to-b from-rose-50 via-white to-rose-100 text-gray-800 flex flex-col min-h-screen font-[Poppins]">

    {{-- 🌸 Navbar --}}
    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-rose-100 transition">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="text-3xl font-bold text-rose-600 tracking-wide font-[Playfair_Display]">
                RumahJahit<span class="text-gray-800">Meri</span>
            </a>

            {{-- Navigasi --}}
            <ul class="hidden md:flex gap-8 text-gray-700 text-base font-medium">
                <li><a href="{{ url('/') }}" class="hover:text-rose-600 transition duration-200">Beranda</a></li>
                <li><a href="{{ route('koleksi.index') }}"
                        class="hover:text-rose-600 transition duration-200">Koleksi</a></li>
                <li><a href="{{ route('tentang') }}" class="hover:text-rose-600 transition duration-200">Tentang</a>
                </li>
                <li><a href="{{ route('kontak') }}" class="hover:text-rose-600 transition duration-200">Kontak</a></li>
            </ul>

            {{-- 🔒 Tombol / Menu User --}}
            @auth
                <div class="flex items-center gap-5 relative">
                    {{-- 🛒 Keranjang --}}
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-rose-600 transition"
                        aria-label="Keranjang">
                        {{-- SVG cart agar tampil di semua device --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M7 18a2 2 0 1 0 0 4a2 2 0 0 0 0-4m10 0a2 2 0 1 0 0 4a2 2 0 0 0 0-4M7.16 14h9.62a2 2 0 0 0 1.94-1.52l1.5-6A1 1 0 0 0 19.26 5H6.21L5.8 3.65A1 1 0 0 0 4.86 3H3a1 1 0 0 0 0 2h1.3l2.2 7.35A2.99 2.99 0 0 0 7.16 14Z" />
                        </svg>

                        @php $count = session('cart_count', 0); @endphp
                        @if($count > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-rose-600 text-white text-[10px] rounded-full px-1.5 min-w-[18px] text-center">
                                {{ $count }}
                            </span>
                        @endif
                    </a>

                    {{-- 👤 Profil Dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center gap-2 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-4 py-2 rounded-full shadow-sm transition">
                            <span class="font-medium text-gray-700 text-sm">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="open" @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white border border-rose-100 shadow-lg rounded-xl overflow-hidden z-50"
                            x-transition>
                            <a href="{{ route('profile.show') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-rose-50 hover:text-rose-600 text-sm">
                                <i class="fas fa-user mr-2 text-rose-500"></i> Profil Saya
                            </a>
                            <a href="{{ route('cart.orders') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-rose-50 hover:text-rose-600 text-sm">
                                <i class="fas fa-box mr-2 text-rose-500"></i> Pesananku
                            </a>
                            <a href="{{ route('cart.history') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-rose-50 hover:text-rose-600 text-sm">
                                <i class="fas fa-box mr-2 text-rose-500"></i> Riwayat Pesanan
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-gray-700 hover:bg-rose-50 hover:text-rose-600 text-sm">
                                    <i class="fas fa-sign-out-alt mr-2 text-rose-500"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                {{-- Belum login --}}
                <a href="{{ route('login') }}"
                    class="bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white px-6 py-2 rounded-full text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-300">
                    ✨ Pesan Sekarang
                </a>
            @endauth
        </div>
    </nav>

    {{-- ✨ Konten --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- 🌷 Footer --}}
    <footer class="bg-rose-50 border-t border-rose-100 mt-10">
        <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-10 text-center md:text-left">
            <div>
                <h3 class="text-2xl font-bold text-rose-600 font-[Playfair_Display] mb-4">Rumah Jahit Meri</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Elegansi, keanggunan, dan kepercayaan menyatu dalam setiap detail karya kami.
                    Setiap kebaya dibuat dengan cinta untuk memancarkan keindahanmu.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-rose-500 mb-3">Navigasi</h3>
                <ul class="space-y-2 text-gray-600 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-rose-500 transition">Beranda</a></li>
                    <li><a href="{{ route('koleksi.index') }}" class="hover:text-rose-500 transition">Koleksi</a></li>
                    <li><a href="#tentang" class="hover:text-rose-500 transition">Tentang</a></li>
                    <li><a href="#kontak" class="hover:text-rose-500 transition">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-rose-500 mb-3">Hubungi Kami</h3>
                <p class="text-gray-600 text-sm">📞 WhatsApp: <span class="font-medium text-rose-600">+62 858-0906-1608</span></p>
                <p class="text-gray-600 text-sm mt-2">✉️ Email: <span
                        class="font-medium text-rose-600"> info@rumahjahitmeri.com</span></p>
            </div>
        </div>
        <div class="text-center text-gray-500 text-sm border-t border-rose-100 py-4">
            © {{ date('Y') }} Rumah Jahit Meri. All rights reserved.
        </div>
    </footer>
</body>

</html>