@extends('layouts.admin')

@section('title', 'Dashboard Admin — Kebaya Modern')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="space-y-10">

   {{-- ===========================
    📊 STATISTIK KOTAK ATAS
=========================== --}}
<div class="grid md:grid-cols-4 sm:grid-cols-2 gap-6">

    @foreach([
        ['label' => 'Total Produk', 'value' => $totalProducts ?? 0, 'icon' => 'fa-shirt', 'color' => 'rose'],
        ['label' => 'Pesanan Masuk', 'value' => $totalOrders ?? 0, 'icon' => 'fa-box', 'color' => 'pink'],
        ['label' => 'Pelanggan Terdaftar', 'value' => $totalUsers ?? 0, 'icon' => 'fa-users', 'color' => 'fuchsia'],
        ['label' => 'Pendapatan Total', 'value' => 'Rp ' . number_format($totalRevenue ?? 0, 0, ',', '.'), 'icon' => 'fa-coins', 'color' => 'amber'],
    ] as $card)

        <div class="bg-white/90 backdrop-blur-md border border-rose-100 rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">

            <div class="flex justify-between items-center">
                <div class="whitespace-nowrap">
                    <h3 class="text-gray-500 text-sm">{{ $card['label'] }}</h3>

                    {{-- ukuran angka diperkecil --}}
                    <p class="text-2xl font-extrabold text-rose-600 mt-1 whitespace-nowrap">
                        {{ $card['value'] }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-inner
                    @if($card['color'] == 'rose') bg-rose-100 text-rose-600
                    @elseif($card['color'] == 'pink') bg-pink-100 text-pink-600
                    @elseif($card['color'] == 'fuchsia') bg-fuchsia-100 text-fuchsia-600
                    @elseif($card['color'] == 'amber') bg-amber-100 text-amber-600
                    @endif
                ">
                    <i class="fa-solid {{ $card['icon'] }} text-xl"></i>
                </div>
            </div>

        </div>

    @endforeach

</div>

    {{-- ===========================
            🛒 PESANAN TERBARU
    ============================ --}}
    <div class="bg-white/90 shadow-xl border border-rose-100 rounded-2xl overflow-hidden">
        <div class="p-6 flex justify-between items-center border-b border-rose-100">
            <h2 class="text-xl font-semibold text-rose-600">Pesanan Terbaru</h2>

            {{-- Link ke halaman daftar pesanan --}}
            <a href="{{ route('admin.orders.details') }}" class="text-sm text-rose-600 hover:underline">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-rose-50 text-rose-600 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Produk</th>
                        <th class="px-6 py-3">Warna</th>
                        <th class="px-6 py-3">Bahan</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders ?? [] as $order)
                        <tr class="border-b hover:bg-rose-50 transition">
                            <td class="px-6 py-3">{{ $order->user->name ?? '-' }}</td>

                            <td class="px-6 py-3">
                                {{ $order->product->name ?? 'Custom' }}
                            </td>

                            <td class="px-6 py-3">{{ $order->warna ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $order->bahan ?? '-' }}</td>

                            <td class="px-6 py-3">{{ $order->created_at->format('d M Y') }}</td>

                            <td class="px-6 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $order->status == 'selesai'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700'
                                    }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
