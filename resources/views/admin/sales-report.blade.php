@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="p-6">
        <h1 class="text-3xl font-bold mb-6 flex items-center gap-2 text-rose-600">
            💖 Laporan Penjualan
        </h1>

        {{-- ========================= --}}
        {{-- FILTER TANGGAL --}}
        {{-- ========================= --}}
        <form method="GET" class="flex flex-col sm:flex-row gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="mt-1 border rounded-md px-3 py-2 w-full sm:w-48 focus:ring focus:ring-rose-200 focus:border-rose-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="mt-1 border rounded-md px-3 py-2 w-full sm:w-48 focus:ring focus:ring-rose-200 focus:border-rose-400">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="bg-rose-500 text-white px-5 py-2 rounded-md hover:bg-rose-600 transition shadow">
                    💐 Filter
                </button>
            </div>
        </form>

        {{-- ========================= --}}
        {{-- STATISTIK RINGKAS --}}
        {{-- ========================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white shadow rounded-lg p-5 border-t-4 border-rose-400 hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <p class="text-3xl font-bold text-rose-600">{{ $totalOrders }}</p>
            </div>

            <div class="bg-white shadow rounded-lg p-5 border-t-4 border-pink-500 hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Total Pendapatan</p>
                <p class="text-3xl font-bold text-pink-600">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white shadow rounded-lg p-5 border-t-4 border-fuchsia-500 hover:shadow-lg transition">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="text-3xl font-bold text-fuchsia-600">{{ $totalProducts }}</p>
            </div>
        </div>

        {{-- ========================= --}}
        {{-- STATISTIK PER PRODUK --}}
        {{-- ========================= --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6 border border-pink-100">
            <h2 class="text-xl font-semibold mb-4 text-rose-600 flex items-center gap-2">
                📦 Statistik Per Produk
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-pink-200 rounded-lg">
                    <thead class="bg-rose-50 text-gray-700 text-sm">
                        <tr>
                            <th class="px-4 py-2 border border-pink-200 text-left">Produk</th>
                            <th class="px-4 py-2 border border-pink-200 text-right">Harga</th>
                            <th class="px-4 py-2 border border-pink-200 text-right">Terjual</th>
                            <th class="px-4 py-2 border border-pink-200 text-right">Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($productStats as $product)
                            <tr class="hover:bg-rose-50 transition">
                                <td class="px-4 py-2 border border-pink-100 font-medium text-gray-800">
                                    {{ $product->name }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100 text-right">
                                    Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100 text-right">
                                    {{ $product->total_sold ?? 0 }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100 text-right text-rose-600 font-semibold">
                                    Rp {{ number_format($product->total_revenue ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">Tidak ada data produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ========================= --}}
        {{-- DAFTAR PESANAN --}}
        {{-- ========================= --}}
        <div class="bg-white shadow rounded-lg p-6 border border-pink-100">
            <h2 class="text-xl font-semibold mb-4 text-rose-600 flex items-center gap-2">
                🧾 Daftar Pesanan
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-pink-200 rounded-lg">
                    <thead class="bg-rose-50 text-gray-700 text-sm">
                        <tr>
                            <th class="px-4 py-2 border border-pink-200">Tanggal</th>
                            <th class="px-4 py-2 border border-pink-200">Pelanggan</th>
                            <th class="px-4 py-2 border border-pink-200">Produk</th>
                            <th class="px-4 py-2 border border-pink-200 text-right">Harga</th>
                            <th class="px-4 py-2 border border-pink-200 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="hover:bg-rose-50 transition">
                                <td class="px-4 py-2 border border-pink-100">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100">
                                    {{ $order->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100">
                                    {{ $order->product->name ?? 'Kebaya Custom' }}
                                </td>

                                {{-- FIXED PRICE --}}
                                <td class="px-4 py-2 border border-pink-100 text-right">
                                    Rp {{ number_format($order->price ?? $order->product->price ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-2 border border-pink-100 text-center">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium text-white
                                        @if ($order->status === 'terkonfirmasi') bg-green-500
                                        @elseif ($order->status === 'dikirim') bg-blue-500
                                        @elseif ($order->status === 'selesai') bg-pink-600
                                        @elseif ($order->status === 'ditolak') bg-rose-500
                                        @else bg-gray-400 @endif">
                                        {{ ucfirst($order->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">
                                    Tidak ada pesanan ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
