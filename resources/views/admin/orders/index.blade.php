@extends('layouts.admin')

@section('title', 'Pesanan — Admin')
@section('page-title', 'Daftar Pesanan')

@section('content')
<div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-700">
        <thead class="bg-rose-50 text-rose-600 uppercase text-xs font-semibold">
            <tr>
                <th class="px-6 py-3">Pelanggan</th>
                <th class="px-6 py-3">Produk</th>
                <th class="px-6 py-3">Warna</th>
                <th class="px-6 py-3">Bahan</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="border-b border-gray-100 hover:bg-rose-50 transition">
                    <td class="px-6 py-3">{{ $order->user->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $order->product->name ?? 'Custom' }}</td>
                    <td class="px-6 py-3">{{ $order->warna }}</td>
                    <td class="px-6 py-3">{{ $order->bahan }}</td>
                    <td class="px-6 py-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $order->status == 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($order->status ?? '-') }}
                        </span>
                    </td>
                    <td class="px-6 py-3">
                        <a href="#" class="text-rose-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-6 text-gray-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
