@extends('layouts.app')

@section('title', 'Pesanan Anda — Kebaya Modern')

@section('content')
    <section class="bg-gradient-to-b from-white to-rose-50 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-[Playfair_Display] text-rose-600 mb-10 text-center">
                ✨ Pesanan Saya
            </h1>

            @if(session('success'))
                <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-3 rounded-lg mb-6 text-center">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ========================== --}}
            {{-- 🔹 PESANAN BERKELOMPOK --}}
            {{-- ========================== --}}
            @if($orderGroups->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($orderGroups as $group)
                        <div
                            class="bg-white rounded-3xl shadow-lg border border-rose-100 overflow-hidden hover:shadow-2xl transition duration-500 group">

                            {{-- 🧾 Header Group --}}
                            <div class="p-5 border-b border-rose-100 bg-gradient-to-r from-rose-50 to-white">
                                <h3 class="text-lg font-semibold text-rose-600">Pesanan #{{ $group->id }}</h3>
                                <p class="text-sm text-gray-500">Dibuat: {{ $group->created_at->format('d M Y') }}</p>
                                <p class="text-sm">
                                    Status:
                                    @php
                                        $statusText = $group->status;
                                        $statusColor = 'text-blue-500';
                                        
                                        // Ubah status "dikirim" jadi "selesai" untuk ambil toko
                                        if ($group->status === 'dikirim' && $group->delivery_option === 'ambil_toko') {
                                            $statusText = 'selesai';
                                            $statusColor = 'text-green-600';
                                        } elseif ($group->status === 'dikirim') {
                                            $statusText = 'dikirim';
                                            $statusColor = 'text-orange-600';
                                        } elseif ($group->status === 'selesai') {
                                            $statusText = 'selesai';
                                            $statusColor = 'text-green-600';
                                        } elseif ($group->status === 'terkonfirmasi') {
                                            $statusColor = 'text-blue-600';
                                        } elseif ($group->status === 'menunggu konfirmasi') {
                                            $statusColor = 'text-yellow-600';
                                        }
                                    @endphp
                                    <span class="font-semibold {{ $statusColor }}">{{ ucfirst($statusText) }}</span>
                                </p>
                            </div>

                            {{-- 🛍 Produk dalam grup --}}
                            <div class="p-5 space-y-3">
                                @foreach($group->orders as $order)
                                    <div class="flex gap-3 border-b border-gray-100 pb-3">
                                        @php
                                            // Tentukan gambar yang akan ditampilkan
                                            if ($order->product_id && $order->product && $order->product->image) {
                                                // Jika ada produk standar dengan gambar
                                                $imagePath = asset('storage/' . $order->product->image);
                                            } elseif ($order->custom_image) {
                                                // Jika ada gambar custom
                                                $imagePath = asset('storage/' . $order->custom_image);
                                            } else {
                                                // Default image
                                                $imagePath = asset('images/default-kebaya.jpg');
                                            }

                                            // Tentukan nama produk
                                            $productName = $order->product ? $order->product->name : 'Kebaya Custom';

                                            // Tentukan bahan dan warna (handle NULL)
                                            $bahan = $order->bahan ?? 'Tidak ditentukan';
                                            $warna = $order->warna ?? 'Tidak ditentukan';
                                        @endphp
                                        <img src="{{ $imagePath }}"
                                            class="w-16 h-16 object-cover rounded-lg border"
                                            alt="{{ $productName }}">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-800">{{ $productName }}</p>
                                            <p class="text-xs text-gray-600">
                                                {{ ucfirst($bahan) }} — {{ ucfirst($warna) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- 💳 Detail Pembayaran --}}
                            <div class="bg-rose-50 border-t border-rose-100 p-5 text-sm text-gray-700 space-y-2">
                                {{-- Status Badge --}}
                                @if($group->status === 'menunggu harga')
                                    <div class="bg-yellow-100 border border-yellow-300 rounded-lg p-3 mb-3">
                                        <p class="text-yellow-800 font-semibold">⏳ Menunggu Harga dari Admin</p>
                                        <p class="text-xs text-yellow-700 mt-1">Admin sedang menentukan harga dan ongkir untuk pesanan Anda.</p>
                                    </div>
                                @elseif($group->status === 'siap bayar')
                                    <div class="bg-blue-100 border border-blue-300 rounded-lg p-3 mb-3">
                                        <p class="text-blue-800 font-semibold">💵 Siap Bayar</p>
                                        <p class="text-xs text-blue-700 mt-1">Harga sudah ditentukan. Silakan lakukan pembayaran.</p>
                                    </div>
                                @endif

                                <div class="flex justify-between">
                                    <span>Status:</span>
                                    <span class="font-semibold 
                                        {{ $group->status === 'menunggu harga' ? 'text-yellow-600' : '' }}
                                        {{ $group->status === 'siap bayar' ? 'text-blue-600' : '' }}
                                        {{ $group->status === 'menunggu konfirmasi' ? 'text-orange-600' : '' }}
                                        {{ $group->status === 'terkonfirmasi' ? 'text-green-600' : '' }}
                                        {{ $group->status === 'dikirim' ? 'text-purple-600' : '' }}">
                                        {{ ucfirst($group->status) }}
                                    </span>
                                </div>

                                @if($group->status !== 'menunggu harga')
                                <div class="flex justify-between">
                                    <span>Subtotal:</span>
                                    <span>Rp {{ number_format($group->orders->sum(fn($o) => $o->price ?? 0), 0, ',', '.') }}</span>
                                </div>

                                {{-- Tampilkan ongkir hanya untuk ekspedisi --}}
                                @if($group->delivery_option === 'ekspedisi')
                                <div class="flex justify-between">
                                    <span>Ongkir:</span>
                                    <span>Rp {{ number_format($group->ongkir ?? 0, 0, ',', '.') }}</span>
                                </div>
                                @endif

                                <div class="flex justify-between font-bold text-base">
                                    <span>Total:</span>
                                    <span class="text-rose-600">Rp {{ number_format($group->orders->sum(fn($o) => $o->price ?? 0) + ($group->ongkir ?? 0), 0, ',', '.') }}</span>
                                </div>
                                @endif

                                <div class="flex justify-between">
                                    <span>Metode Pembayaran:</span>
                                    <span>{{ strtoupper($group->payment_method ?? 'Belum dipilih') }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Pengiriman:</span>
                                    <span>{{ $group->delivery_option == 'ambil_toko' ? 'Ambil di Toko' : 'Ekspedisi' }}</span>
                                </div>

                                {{-- TANGGAL JADI untuk semua jenis pengiriman --}}
                                @if($group->tanggal_jadi)
                                    <div class="flex justify-between">
                                        <span>Tanggal Jadi:</span>
                                        <span class="text-blue-600 font-medium">
                                            {{ \Carbon\Carbon::parse($group->tanggal_jadi)->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Tampilkan pengambilan hanya untuk ambil_toko --}}
                                @if($group->delivery_option == 'ambil_toko' && $group->pickup_date)
                                    <div class="flex justify-between">
                                        <span>{{ $group->payment_method === 'offline' ? 'Tanggal Pengukuran:' : 'Tanggal Pengambilan:' }}</span>
                                        <span>{{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}</span>
                                    </div>
                                @endif

                                {{-- NOMOR RESI & TANGGAL PENGIRIMAN (Hanya untuk ekspedisi) --}}
                                @if($group->delivery_option === 'ekspedisi')
                                    @php
                                        $tracking = $group->orders->pluck('tracking_number')->filter()->first();
                                    @endphp

                                    <div class="flex justify-between">
                                        <span>Nomor Resi:</span>
                                        @if($tracking)
                                            <span class="text-green-600 font-medium">
                                                {{ $tracking }}
                                            </span>
                                        @else
                                            <span class="text-yellow-600 font-medium">
                                                ⚠️ Belum tersedia
                                            </span>
                                        @endif
                                    </div>

                                    @if($group->shipped_at)
                                        <div class="flex justify-between">
                                            <span>Tanggal Pengiriman:</span>
                                            <span class="text-green-600 font-medium">
                                                {{ \Carbon\Carbon::parse($group->shipped_at)->translatedFormat('d F Y, H:i') }}
                                            </span>
                                        </div>
                                    @endif
                                @endif

                            </div>

                            {{-- 📄 Tombol Aksi --}}
                            <div class="p-5 bg-gradient-to-r from-rose-50 to-white border-t border-rose-100 rounded-b-2xl">
                                
                                {{-- Form Upload Bukti Bayar (hanya untuk status siap bayar) --}}
                                @if($group->status === 'siap bayar')
                                <form action="{{ route('cart.uploadPaymentProof', $group->id) }}" method="POST" enctype="multipart/form-data" 
                                    class="space-y-4 mb-4" x-data="{ metodePembayaran: 'transfer_bank' }">
                                    @csrf
                                    
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <p class="text-sm font-semibold text-blue-800 mb-3">💳 Lakukan Pembayaran</p>
                                        
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                                        <select name="payment_method" x-model="metodePembayaran" required
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-3">
                                            <option value="transfer_bank">Transfer Bank</option>
                                            <option value="qris">QRIS</option>
                                            <option value="ewallet">E-Wallet</option>
                                        </select>

                                        {{-- Info Pembayaran --}}
                                        <div class="bg-white rounded-lg p-3 mb-3 text-xs" x-show="metodePembayaran === 'transfer_bank'">
                                            <p class="font-semibold mb-1">🏦 Transfer Bank BRI</p>
                                            <p>No. Rek: 110001007887535</p>
                                            <p>A/n: Meri Purnama</p>
                                        </div>

                                        <div class="bg-white rounded-lg p-3 mb-3 text-xs text-center" x-show="metodePembayaran === 'qris'">
                                            <p class="font-semibold mb-2">🔳 Scan QRIS</p>
                                            <img src="{{ asset('storage/assets/qriss.jpg') }}" class="mx-auto w-32 h-32 rounded">
                                        </div>

                                        <div class="bg-white rounded-lg p-3 mb-3 text-xs" x-show="metodePembayaran === 'ewallet'">
                                            <p class="font-semibold mb-1">📱 E-Wallet</p>
                                            <p>DANA/OVO/Gopay: 0895-1234-56789</p>
                                        </div>

                                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Pembayaran</label>
                                        <input type="file" name="payment_proof" accept="image/*" required
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-3">
                                        
                                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">
                                            ✅ Upload Bukti Bayar
                                        </button>
                                    </div>
                                </form>
                                @endif

                                <div class="flex flex-wrap justify-between items-center gap-3">
                                    <div class="flex items-center gap-2 text-gray-600 text-sm">
                                        <i class="fa-solid fa-receipt text-rose-500"></i>
                                        <span>ID Pesanan: #{{ str_pad($group->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>

                                    @if($group->status !== 'menunggu harga' && $group->status !== 'siap bayar')
                                    <div class="flex gap-2">
                                        <a href="{{ route('cart.invoice', $group->id) }}"
                                            class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-4 py-2 rounded-full text-sm font-medium hover:shadow-md transition">
                                            📄 Lihat Invoice
                                        </a>
                                        <a href="{{ route('cart.invoice.download', $group->id) }}"
                                            class="inline-flex items-center gap-2 bg-white border border-rose-400 text-rose-600 px-4 py-2 rounded-full text-sm font-medium hover:bg-rose-50 transition">
                                            ⬇️ Download
                                        </a>
                                    </div>
                                    @endif
                                </div>

                                @if($group->delivery_option === 'ekspedisi' && $group->status === 'dikirim')
                                <form action="{{ route('cart.orders.confirmReceived', $group->id) }}" method="POST" class="w-full mt-4">
                                    @csrf
                                    <button class="w-full bg-green-600 text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-green-700 shadow">
                                        ✔ Pesanan Sudah Diterima
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- ========================== --}}
            {{-- 🔹 PAGINATION LINKS --}}
            {{-- ========================== --}}
            @if($orderGroups->count() > 0)
                <div class="mt-10 flex justify-center">
                    {{ $orderGroups->links() }}
                </div>
            @endif

            {{-- ========================== --}}
            {{-- 🔹 JIKA TIDAK ADA PESANAN --}}
            {{-- ========================== --}}
            @if($orderGroups->count() === 0)
                <div class="text-center py-20 text-gray-500">
                    <i class="fa-solid fa-box text-5xl mb-4 text-rose-300"></i>
                    <p class="text-lg">Belum ada pesanan aktif.</p>
                    <a href="{{ route('koleksi.index') }}"
                        class="inline-block mt-6 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
                        ✨ Lihat Koleksi
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
