<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — Kebaya Modern')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Alpine.js --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-rose-50 via-white to-rose-100 flex font-[Poppins]"
    x-data="{ sidebarOpen: false, dropdownOpen: false, orderMenuOpen: {{ request()->is('admin/orders*') ? 'true' : 'false' }} }">

    {{-- 🌈 SIDEBAR --}}
    <aside
        class="w-64 h-screen fixed top-0 left-0 bg-white/80 backdrop-blur-md border-r border-rose-100 shadow-xl transition-transform duration-300 flex flex-col z-50"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-64 md:translate-x-0'">

        {{-- Logo --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-rose-100">
            <h2 class="text-2xl font-[Playfair_Display] text-rose-600 tracking-wide">
                Dashboard<span class="text-gray-800">Admin</span>
            </h2>
            <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-rose-600 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Navigasi --}}
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2 text-sm font-medium">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-rose-100 hover:text-rose-600 transition
               {{ request()->is('admin/dashboard') ? 'bg-rose-100 text-rose-600 shadow-sm' : 'text-gray-700' }}">
                <i class="fa-solid fa-chart-line text-sm"></i> Dashboard
            </a>

            {{-- Dropdown Pesanan --}}
            <div x-data="{ open: orderMenuOpen }" class="space-y-1">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-gray-700 hover:text-rose-600 hover:bg-rose-100 transition">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-box text-sm"></i>
                        <span>Pesanan</span>
                    </div>
                    <i :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"
                        class="fa-solid text-xs transition-transform duration-200"></i>
                </button>

                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="pl-10 space-y-1">
                    <a href="{{ route('admin.orders.payments') }}" class="block px-4 py-2.5 rounded-lg hover:bg-rose-100 hover:text-rose-600 transition
                       {{ request()->is('admin/orders/payments') ? 'bg-rose-100 text-rose-600' : 'text-gray-700' }}">
                        💳 Pembayaran
                    </a>
                    <a href="{{ route('admin.orders.details') }}" class="block px-4 py-2.5 rounded-lg hover:bg-rose-100 hover:text-rose-600 transition
                       {{ request()->is('admin/orders/details') ? 'bg-rose-100 text-rose-600' : 'text-gray-700' }}">
                        📋 Detail Pesanan
                    </a>
                    <a href="{{ route('admin.orders.history') }}"
                        class="block px-3 py-1.5 rounded-lg text-sm {{ request()->is('admin/orders/history') ? 'bg-rose-100 text-rose-600' : 'hover:bg-rose-50 text-gray-700' }}">
                        🕓 Riwayat Pesanan
                    </a>
                </div>
            </div>

            {{-- Produk --}}
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-rose-100 hover:text-rose-600 transition
               {{ request()->is('admin/products*') ? 'bg-rose-100 text-rose-600 shadow-sm' : 'text-gray-700' }}">
                <i class="fa-solid fa-shirt text-sm"></i> Produk
            </a>

            {{-- Pengguna --}}
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-rose-100 hover:text-rose-600 transition
               {{ request()->is('admin/users*') ? 'bg-rose-100 text-rose-600 shadow-sm' : 'text-gray-700' }}">
                <i class="fa-solid fa-users text-sm"></i> Pengguna
            </a>

            {{-- Laporan penjualan --}}
            <a href="{{ route('admin.sales.report') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-rose-100 hover:text-rose-600 transition
   {{ request()->is('admin/sales*') ? 'bg-rose-100 text-rose-600 shadow-sm' : 'text-gray-700' }}">
                <i class="fa-solid fa-chart-line text-sm"></i> Laporan Penjualan
            </a>
        </nav>

        {{-- Logout --}}
        <div class="px-4 py-5 border-t border-rose-100 bg-gradient-to-r from-rose-50 to-white">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-gradient-to-r from-rose-600 to-rose-500 text-white py-2.5 rounded-lg font-semibold 
                        hover:shadow-lg hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- 🌸 MAIN AREA --}}
    <div class="flex-1 flex flex-col min-h-screen md:ml-64">

        {{-- 🔝 TOP NAVBAR --}}
        <header
            class="bg-white/80 backdrop-blur-md border-b border-rose-100 shadow-sm sticky top-0 z-40 px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-rose-600 text-xl">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="text-lg md:text-xl font-semibold text-gray-700 tracking-wide">@yield('page-title')</h1>
            </div>

            {{-- Profil Dropdown --}}
            <div class="relative">
                <button @click="dropdownOpen = !dropdownOpen"
                    class="flex items-center gap-2 p-2 hover:bg-rose-50 rounded-full transition">
                    <div
                        class="w-9 h-9 bg-rose-200 rounded-full flex items-center justify-center text-rose-700 font-bold shadow-inner">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                </button>

                <div x-show="dropdownOpen" @click.away="dropdownOpen = false"
                    class="absolute right-0 mt-3 bg-white border border-rose-100 shadow-xl rounded-xl overflow-hidden text-sm w-44 z-50"
                    x-transition>
                    <a href="#" class="block px-4 py-2 hover:bg-rose-50 text-gray-700">Profil Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-rose-50 text-gray-700">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- ✨ CONTENT --}}
        <main class="flex-1 p-8 bg-gradient-to-br from-white via-rose-50/40 to-white">
            <div
                class="bg-white/90 backdrop-blur-md rounded-3xl shadow-lg p-6 border border-rose-100/60 hover:shadow-xl transition-all duration-500">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>