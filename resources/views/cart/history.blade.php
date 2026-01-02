@extends('layouts.app')

@section('title', 'Riwayat Pesanan — Kebaya Modern')

@section('content')
    <section class="bg-gradient-to-b from-white to-rose-50 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-[Playfair_Display] text-rose-600 mb-10 text-center">
                🕓 Riwayat Pesanan
            </h1>

            @if($groups->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($groups as $group)
                        <div
                            class="bg-white shadow-lg rounded-3xl border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-500 group">

                            {{-- HEADER --}}
                            <div
                                class="px-6 py-4 flex justify-between items-center
                                                                {{ $group->status === 'ditolak' ? 'bg-red-600' : 'bg-rose-600' }} text-white">

                                <span class="font-semibold text-lg">#INV{{ str_pad($group->id, 4, '0', STR_PAD_LEFT) }}</span>

                                {{-- NOMOR RESI (Jika ekspedisi) --}}
                                @if($group->delivery_option === 'ekspedisi')
                                    @php
                                        // Ambil nomor resi dari order yang punya tracking_number
                                        $tracking = $group->orders->pluck('tracking_number')->filter()->first();
                                    @endphp

                                    @if($tracking)
                                        <div class="mt-1 text-xs bg-white/20 px-3 py-1 rounded-full">
                                            📦 Resi: <strong>{{ $tracking }}</strong>
                                        </div>
                                    @else
                                        <div class="mt-1 text-xs bg-white/20 px-3 py-1 rounded-full">
                                            ⚠️ Resi belum tersedia
                                        </div>
                                    @endif
                                @endif


                                <span
                                    class="text-sm px-3 py-1 rounded-full 
                                                                    {{ $group->status === 'ditolak' ? 'bg-white/30' : 'bg-white/20' }}">
                                    {{ ucfirst($group->status) }}
                                </span>
                            </div>

                            {{-- PRODUK --}}
                            <div class="p-6 space-y-3">
                                @foreach($group->orders as $order)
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
                                    <div
                                        class="flex items-center gap-3 border border-rose-100 rounded-xl p-3 hover:bg-rose-50 transition">
                                        <img src="{{ $imagePath }}"
                                            class="w-16 h-16 rounded-lg object-cover border"
                                            alt="{{ $productName }}">
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">
                                                {{ $productName }}
                                            </p>
                                            <p class="text-xs text-gray-600">Warna: {{ ucfirst($warna) }}</p>
                                            <p class="text-xs text-gray-600">Bahan: {{ ucfirst($bahan) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- RINGKASAN --}}
                            @php
                                $subtotal = $group->orders->sum(fn($o) => $o->price ?? ($o->product?->price ?? 0));
                                $ongkir = $group->ongkir ?? 0;
                                $total = $subtotal + $ongkir;
                            @endphp

                            <div class="bg-rose-50 border-t border-rose-100 p-5 text-sm text-gray-700 space-y-2">
                                <div class="flex justify-between">
                                    <span>Subtotal:</span>
                                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>

                                {{-- Tampilkan ongkir hanya untuk ekspedisi yang memiliki ongkir --}}
                                @if($group->delivery_option === 'ekspedisi')
                                    <div class="flex justify-between">
                                        <span>Ongkir:</span>
                                        @if($group->ongkir !== null)
                                            <span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-yellow-600 font-medium">⚠️ Masih diproses</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex justify-between font-semibold text-rose-600 text-base">
                                    <span>Total:</span>
                                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>

                                {{-- Tampilkan pengambilan hanya untuk ambil_toko atau pengiriman hanya untuk ekspedisi --}}
                                @if($group->delivery_option === 'ambil_toko')
                                    <div class="flex justify-between">
                                        <span>{{ $group->payment_method === 'offline' ? 'Pengukuran:' : 'Pengambilan:' }}</span>
                                        @if($group->payment_method === 'offline')
                                            {{-- Custom Offline: Gunakan pickup_date sebagai tanggal pengukuran --}}
                                            @if($group->pickup_date)
                                                <span class="text-green-600 font-medium">
                                                    {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}
                                                </span>
                                            @else
                                                <span class="text-yellow-600 font-medium">
                                                    ⚠️ Menunggu konfirmasi
                                                </span>
                                            @endif
                                        @else
                                            {{-- Online: Gunakan pickup_date --}}
                                            @if($group->pickup_date)
                                                <span class="text-green-600 font-medium">
                                                    {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}
                                                </span>
                                            @else
                                                <span class="text-yellow-600 font-medium">
                                                    ⚠️ Menunggu konfirmasi
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                @elseif($group->delivery_option === 'ekspedisi')
                                    <div class="flex justify-between">
                                        <span>Pengiriman:</span>
                                        @if($group->shipped_at)
                                            <span class="text-green-600 font-medium">
                                                {{ \Carbon\Carbon::parse($group->shipped_at)->translatedFormat('d F Y') }}
                                            </span>
                                        @else
                                            <span class="text-yellow-600 font-medium">
                                                ⚠️ Menunggu pengiriman
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- 🔴 STATUS DITOLAK — TAMPILKAN UPLOAD ULANG --}}
                            @if($group->status === 'ditolak')
                                <div class="p-5 bg-red-50 border-t border-red-200">
                                    <p class="text-red-600 font-semibold text-sm mb-3">
                                        ❌ Pembayaran ditolak — silakan upload ulang bukti pembayaran.
                                    </p>

                                    <form action="{{ route('cart.reuploadPayment', $group->id) }}" method="POST"
                                        enctype="multipart/form-data" class="space-y-3">
                                        @csrf

                                        <input type="file" name="payment_proof"
                                            class="w-full border border-red-300 rounded-lg px-3 py-2" accept="image/*" required>

                                        <button
                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow">
                                            🔄 Upload Ulang Bukti Pembayaran
                                        </button>
                                    </form>
                                </div>
                            @endif

                            {{-- TOMBOL AKSI (DISEMBUNYIKAN JIKA DITOLAK) --}}
                            @if($group->status !== 'ditolak')
                                <div class="p-5 flex justify-between items-center bg-white border-t border-rose-100">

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
                    @endforeach
                </div>
            @else
                {{-- Jika kosong --}}
                <div class="text-center py-20 text-gray-500">
                    <i class="fa-solid fa-clock text-5xl mb-4 text-rose-300"></i>
                    <p class="text-lg">Belum ada pesanan selesai atau ditolak.</p>
                    <a href="{{ route('koleksi.index') }}"
                        class="inline-block mt-6 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
                        ✨ Belanja Sekarang
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection