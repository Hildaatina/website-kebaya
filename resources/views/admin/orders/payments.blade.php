@extends('layouts.admin')

@section('title', 'Konfirmasi Pembayaran — Admin')
@section('page-title', '💳 Manajemen Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">

{{-- ========================== --}}
{{-- 🔹 SECTION 1: MENUNGGU HARGA --}}
{{-- ========================== --}}
@if($pendingPriceGroups->count() > 0)
<div class="mb-12">
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg">
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-yellow-800">⚠️ Pesanan Menunggu Harga ({{ $pendingPriceGroups->count() }})</h3>
                <p class="text-sm text-yellow-700">Tentukan harga untuk produk custom dan ongkir agar customer bisa melakukan pembayaran.</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        @foreach($pendingPriceGroups as $group)
        <div class="bg-white rounded-3xl shadow-md border-2 border-yellow-300 p-8 hover:shadow-xl transition">
            <div class="flex flex-col md:flex-row justify-between items-start mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Pesanan dari {{ $group->user->name }}</h3>
                    <p class="text-sm text-gray-500">📅 {{ $group->created_at->format('d M Y, H:i') }}</p>
                    <p class="text-sm text-gray-500">🚚 {{ $group->delivery_option == 'ambil_toko' ? 'Ambil di Toko' : 'Ekspedisi' }}</p>
                    @if($group->alamat)
                        <p class="text-sm text-gray-600">📍 {{ $group->alamat->detail }}</p>
                    @endif
                </div>
                <span class="px-4 py-1.5 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                    Menunggu Harga
                </span>
            </div>

            {{-- Produk --}}
            <div class="border-t border-b border-gray-200 py-4 mb-6">
                <h4 class="text-gray-700 font-semibold mb-3">🧺 Produk dalam Pesanan</h4>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($group->orders as $order)
                    <div class="flex items-start gap-4 bg-gray-50 p-3 rounded-xl border">
                        <img src="{{ $order->display_image }}" class="w-16 h-16 object-cover rounded-lg border">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-700 text-sm">
                                {{ $order->product->name ?? '🎨 Kebaya Custom' }}
                            </h4>
                            <p class="text-xs text-gray-500">{{ $order->warna }} | {{ $order->bahan }}</p>
                            
                            {{-- Harga --}}
                            @if($order->price)
                                <p class="text-green-600 font-semibold text-sm mt-1">
                                    ✅ Rp {{ number_format($order->price, 0, ',', '.') }}
                                </p>
                            @else
                                {{-- Form Harga untuk Custom --}}
                                <form action="{{ route('admin.orders.updateCustomPrice', $order->id) }}" method="POST" class="mt-2 flex gap-2">
                                    @csrf
                                    <input type="number" name="price" value="{{ $order->price ?? '' }}" required
                                        class="border border-yellow-400 rounded px-2 py-1 text-sm w-32"
                                        placeholder="Harga (Rp)">
                                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs font-semibold">
                                        💰 Set
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Form Ongkir --}}
            <div class="grid md:grid-cols-2 gap-4">
                {{-- Ongkir: Hanya untuk ekspedisi --}}
                @if($group->delivery_option === 'ekspedisi')
                <form action="{{ route('admin.orders.updateOngkir', $group->id) }}" method="POST" class="space-y-2">
                    @csrf
                    <label class="text-sm font-medium text-gray-700">🚚 Ongkir (Rp)</label>
                    <div class="flex gap-2">
                        <input type="number" name="ongkir" value="{{ $group->ongkir ?? '' }}" min="0"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <button class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            Simpan
                        </button>
                    </div>
                    @if($group->ongkir !== null)
                        <p class="text-green-600 text-xs">✅ Ongkir sudah diset: Rp {{ number_format($group->ongkir, 0, ',', '.') }}</p>
                    @else
                        <p class="text-yellow-600 text-xs">⚠️ Ongkir belum diset</p>
                    @endif
                </form>
                @else
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">🚚 Ongkir</label>
                    <div class="bg-green-50 border border-green-200 rounded-lg px-3 py-2">
                        <p class="text-green-700 font-semibold text-sm">✅ Ambil di Toko (Rp 0)</p>
                        <p class="text-xs text-green-600">Tidak perlu ongkir</p>
                    </div>
                </div>
                @endif

                <!-- <form action="{{ route('admin.orders.updatePickupDate', $group->id) }}" method="POST" class="space-y-2">
                    @csrf
                    <label class="text-sm font-medium text-gray-700">📅 Tanggal Siap</label>
                    <div class="flex gap-2">
                        <input type="date" name="pickup_date" value="{{ $group->pickup_date ?? '' }}"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            Simpan
                        </button>
                    </div>
                </form> -->
            </div>

            {{-- Tombol Manual: Tandai Siap Bayar --}}
            @php
                $allHavePrice = $group->orders->every(fn($o) => $o->price !== null && $o->price >= 0);
                $canMarkReady = $allHavePrice && ($group->delivery_option === 'ambil_toko' || $group->ongkir !== null);
            @endphp

            @if($canMarkReady)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <form action="{{ route('admin.orders.markAsReady', $group->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg">
                        ✅ Tandai Siap Bayar (Semua Harga Sudah Lengkap)
                    </button>
                </form>
            </div>
            @else
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                    <p class="text-yellow-800 font-semibold text-sm">
                        ⚠️ Belum bisa ditandai siap bayar
                    </p>
                    <p class="text-yellow-700 text-xs mt-1">
                        @if(!$allHavePrice)
                            Masih ada produk yang belum ada harga
                        @elseif($group->delivery_option === 'ekspedisi' && $group->ongkir === null)
                            Ongkir ekspedisi belum diset
                        @endif
                    </p>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ========================== --}}
{{-- 🔹 SECTION 2: SIAP BAYAR --}}
{{-- ========================== --}}
@if($readyToPayGroups->count() > 0)
<div class="mb-12">
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-blue-800">💵 Siap Bayar ({{ $readyToPayGroups->count() }})</h3>
                <p class="text-sm text-blue-700">Pesanan sudah ada harga final. Menunggu customer melakukan pembayaran.</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        @foreach($readyToPayGroups as $group)
        <div class="bg-white rounded-3xl shadow-md border-2 border-blue-300 p-8">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $group->user->name }}</h3>
                    <p class="text-sm text-gray-500">📅 {{ $group->created_at->format('d M Y') }}</p>
                </div>
                <span class="px-4 py-1.5 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                    Siap Bayar
                </span>
            </div>

            @php
                $subtotal = $group->orders->sum(fn($o) => $o->price ?? 0);
                $total = $subtotal + ($group->ongkir ?? 0);
            @endphp

            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm"><strong>Subtotal:</strong> Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                <p class="text-sm"><strong>Ongkir:</strong> Rp {{ number_format($group->ongkir ?? 0, 0, ',', '.') }}</p>
                <p class="text-lg font-bold text-blue-600"><strong>Total:</strong> Rp {{ number_format($total, 0, ',', '.') }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ========================== --}}
{{-- 🔹 SECTION 3: MENUNGGU KONFIRMASI --}}
{{-- ========================== --}}
@if($waitingConfirmationGroups->count() > 0)
<div class="mb-12">
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-green-800">✅ Menunggu Konfirmasi Pembayaran ({{ $waitingConfirmationGroups->count() }})</h3>
                <p class="text-sm text-green-700">Customer sudah upload bukti pembayaran. Silakan verifikasi.</p>
            </div>
        </div>
    </div>

    <div class="space-y-8">
        @foreach($waitingConfirmationGroups as $group)
            <div class="bg-white rounded-3xl shadow-md border border-rose-100 p-8 hover:shadow-xl transition-all duration-500">
                {{-- 🧾 Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Pembayaran dari {{ $group->user->name }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">📅 Tanggal: {{ $group->created_at->format('d M Y') }}</p>
                        <p class="text-sm text-gray-500">💳 Metode: {{ strtoupper($group->payment_method ?? '-') }}</p>
                        <p class="text-sm text-gray-500">🚚 Pengiriman: {{ ucfirst($group->delivery_option ?? '-') }}</p>
                        {{-- ⬇➡ ALAMAT BARU --}}
                        @php
                            $alamatPesanan = $group->orders->first()?->alamat ?? null;
                        @endphp

                        @if($alamatPesanan)
                            <p class="text-sm text-gray-600">
                                📍 Alamat: <span class="font-medium">{{ $alamatPesanan }}</span>
                            </p>
                        @endif
                    </div>

                    {{-- Bukti Pembayaran --}}
                    <div class="text-center md:text-right">
                        @if($group->payment_proof)
                            <a href="{{ asset('storage/' . $group->payment_proof) }}" target="_blank" class="block">
                                <img src="{{ asset('storage/' . $group->payment_proof) }}" alt="Bukti Pembayaran"
                                    class="w-32 h-32 object-cover rounded-xl border shadow hover:scale-105 transition-transform">
                            </a>
                            <p class="text-xs text-gray-500 mt-2">Klik untuk memperbesar</p>
                        @else
                            <p class="text-gray-400 text-sm italic">Tidak ada bukti pembayaran.</p>
                        @endif
                    </div>
                </div>

                {{-- 🛍️ Daftar Produk --}}
                <div class="border-t border-b border-rose-100 py-4 mb-6">
                    <h4 class="text-gray-700 font-semibold mb-3">🧺 Produk dalam Pesanan</h4>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($group->orders as $order)
                            <div
                                class="flex items-center gap-4 bg-rose-50/50 p-3 rounded-xl border border-rose-100 hover:bg-rose-100/50 transition-all">
                                <img src="{{ $order->display_image }}" class="w-16 h-16 object-cover rounded-lg border shadow-sm">
                                <div>
                                    <h4 class="font-semibold text-gray-700 text-sm">
                                        {{ $order->product->name ?? 'Kebaya Custom' }}
                                    </h4>
                                    <p class="text-xs text-gray-500">Warna: {{ $order->warna }}</p>
                                    <p class="text-xs text-gray-500">Bahan: {{ $order->bahan }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 🔘 Aksi Konfirmasi --}}
                <div class="flex flex-wrap gap-4 justify-end">
                    <form action="{{ route('admin.orders.updateStatus', $group->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="terkonfirmasi">
                        <button
                            class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fa-solid fa-check"></i> Terima Pembayaran
                        </button>
                    </form>

                    <form action="{{ route('admin.orders.updateStatus', $group->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="ditolak">
                        <button
                            class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-5 py-2.5 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fa-solid fa-times"></i> Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Jika semua kosong --}}
@if($pendingPriceGroups->count() === 0 && $readyToPayGroups->count() === 0 && $waitingConfirmationGroups->count() === 0)
<div class="text-center py-20 text-gray-500">
    <i class="fa-solid fa-credit-card text-5xl mb-4 text-rose-300"></i>
    <p class="text-lg font-medium">Belum ada pesanan yang perlu diproses.</p>
</div>
@endif

</div>
@endsection