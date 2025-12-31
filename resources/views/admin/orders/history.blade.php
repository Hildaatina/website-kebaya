@extends('layouts.admin')

@section('title', 'Riwayat Pesanan — Admin')
@section('page-title', '🕓 Riwayat Pesanan')

@section('content')
<div class="space-y-6">
    @forelse ($groups as $group)
        <div class="bg-white rounded-2xl shadow-md p-6 border border-rose-100 hover:shadow-lg transition-all">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Pesanan dari {{ $group->user->name }}</h3>
                    <p class="text-sm text-gray-600">Tanggal: {{ $group->created_at->format('d M Y') }}</p>
                    <p class="text-sm text-gray-600">Metode: {{ strtoupper($group->payment_method) }}</p>
                    <p class="text-sm text-gray-600">Pengiriman: {{ ucfirst($group->delivery_option) }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                    ✅ Selesai
                </span>
            </div>

            {{-- Daftar Produk --}}
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                @foreach ($group->orders as $order)
                    @php
                        // Tentukan gambar yang akan ditampilkan
                        if ($order->product && $order->product->image) {
                            $imagePath = asset('storage/' . $order->product->image);
                        } elseif ($order->custom_image) {
                            $imagePath = asset('storage/' . $order->custom_image);
                        } else {
                            $imagePath = asset('images/default-kebaya.jpg');
                        }
                    @endphp
                    <div class="flex items-center gap-3 border p-3 rounded-xl hover:shadow-sm transition">
                        <img src="{{ $imagePath }}"
                             class="w-20 h-20 object-cover rounded-lg border">
                        <div>
                            <p class="font-semibold">{{ $order->product->name ?? 'Custom' }}</p>
                            <p class="text-sm text-gray-500">Warna: {{ $order->warna ?? '-' }}</p>
                            <p class="text-sm text-gray-500">Bahan: {{ $order->bahan ?? '-' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Harga --}}
            @php
                $subtotal = $group->orders->sum(fn($order) => $order->price ?? 0);
                $ongkir = $group->ongkir ?? 0;
                $total = $subtotal + $ongkir;
            @endphp

            <div class="bg-rose-50 p-4 rounded-xl border border-rose-100 text-sm">
                <p><strong>Subtotal Produk:</strong> Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                <p><strong>Ongkir:</strong> Rp {{ number_format($ongkir, 0, ',', '.') }}</p>
                <p class="text-lg mt-2 font-semibold text-rose-600">
                    Total: Rp {{ number_format($total, 0, ',', '.') }}
                </p>

                @if($group->pickup_date)
                    <p class="mt-2 text-green-600 text-sm">
                        📅 Diambil pada: {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}
                    </p>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-20 text-gray-500">
            <i class="fa-solid fa-clock text-5xl mb-4 text-rose-300"></i>
            <p class="text-lg">Belum ada pesanan yang selesai.</p>
        </div>
    @endforelse
</div>
@endsection
