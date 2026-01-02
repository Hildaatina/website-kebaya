@extends('layouts.app')

@section('title', 'Invoice — Kebaya Modern')

@section('content')
    <section class="py-16 bg-gradient-to-b from-white to-rose-50">
        <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-lg p-10 border border-rose-100">
            {{-- Header --}}
            <div class="flex justify-between items-center mb-10 border-b border-rose-100 pb-5">
                <div>
                    <h2 class="text-3xl font-[Playfair_Display] text-rose-600">Invoice</h2>
                    <p class="text-sm text-gray-500">#INV-{{ str_pad($group->id, 5, '0', STR_PAD_LEFT) }}</p>
                    {{-- ⭐ NOMOR RESI --}}
                    @if($group->delivery_option === 'ekspedisi')
                        @php
                            $tracking = $group->orders->pluck('tracking_number')->filter()->first();
                        @endphp

                        <p><strong>Nomor Resi:</strong>
                            @if($tracking)
                                <span class="text-green-700 font-semibold">
                                    {{ $tracking }}
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                    Belum tersedia
                                </span>
                            @endif
                        </p>
                    @endif
                    <p class="text-xs text-gray-400">Tanggal: {{ $group->created_at->format('d M Y') }}</p>
                </div>
                <img src="{{ asset('storage/assets/Logo.jpg') }}" alt="Logo" class="w-32">
            </div>

            {{-- Detail --}}
            <div class="grid md:grid-cols-2 gap-6 mb-8 text-sm text-gray-700">
                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">🧍‍♀️ Detail Pelanggan</h4>
                    <p><strong>Nama:</strong> {{ $group->user->name }}</p>
                    <p><strong>Email:</strong> {{ $group->user->email }}</p>
                    <p><strong>Alamat:</strong> {{ $group->alamat->detail ?? '-' }}</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 mb-2">📦 Detail Pesanan</h4>
                    <p><strong>Metode Bayar:</strong> {{ strtoupper($group->payment_method ?? '-') }}</p>
                    <p><strong>Pengiriman:</strong>
                        {{ $group->delivery_option == 'ambil_toko' ? 'Ambil di Toko' : 'Ekspedisi' }}</p>

                    @if($group->delivery_option == 'ambil_toko')
                        <p><strong>{{ $group->payment_method === 'offline' ? 'Tanggal Pengukuran:' : 'Tanggal Pengambilan:' }}</strong>
                            @if($group->pickup_date)
                                {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Masih diproses</span>
                            @endif
                        </p>
                    @else
                        <p><strong>Tanggal Pengiriman:</strong>
                            @if($group->shipped_at)
                                {{ \Carbon\Carbon::parse($group->shipped_at)->translatedFormat('d F Y') }}
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Menunggu pengiriman</span>
                            @endif
                        </p>

                        <p><strong>Ongkir:</strong>
                            @if($group->ongkir)
                                Rp {{ number_format($group->ongkir, 0, ',', '.') }}
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Masih diproses</span>
                            @endif
                        </p>
                    @endif

                </div>

            </div>

            {{-- Daftar Produk --}}
            <table class="w-full text-sm border-t border-b border-gray-200 mb-8">
                <thead class="bg-rose-50">
                    <tr class="text-left">
                        <th class="py-3 px-3">Produk</th>
                        <th class="py-3 px-3">Bahan</th>
                        <th class="py-3 px-3">Warna</th>
                        <th class="py-3 px-3 text-right">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @foreach($group->orders as $order)
                        @php
                            // Gunakan order->price, atau jika kosong gunakan product->price
                            $harga = $order->price ?? ($order->product?->price ?? 0);
                            $productName = $order->product ? $order->product->name : 'Kebaya Custom';
                            $bahan = $order->bahan ?? '-';
                            $warna = $order->warna ?? '-';
                            $subtotal += $harga;
                        @endphp
                        <tr class="border-b">
                            <td class="py-3 px-3">{{ $productName }}</td>
                            <td class="py-3 px-3">{{ $bahan }}</td>
                            <td class="py-3 px-3">{{ $warna }}</td>
                            <td class="py-3 px-3 text-right">
                                Rp {{ number_format($harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Total --}}
            @php $total = $subtotal + ($group->ongkir ?? 0); @endphp
            <div class="flex justify-end">
                <div class="text-sm text-gray-700">
                    <p><strong>Subtotal:</strong> Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    <p><strong>Ongkir:</strong> Rp {{ number_format($group->ongkir ?? 0, 0, ',', '.') }}</p>
                    <p class="text-lg font-semibold text-rose-600 mt-2">Total: Rp {{ number_format($total, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="text-center mt-10">
                <a href="{{ route('cart.invoice.download', $group->id) }}"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
                    ⬇️ Download PDF
                </a>
            </div>
        </div>
    </section>
@endsection