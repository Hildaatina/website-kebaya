@extends('layouts.admin')
{{-- Sesuaikan dengan layout yang kamu pakai, contoh: layouts.app --}}

@section('title', 'Detail Pengguna — Kebaya Modern')

@section('page-title')
    Detail Pengguna
@endsection

@section('content')
    <div class="space-y-10">

        {{-- 🔹 Header User --}}
        <div class="flex items-center gap-5">
            <div
                class="w-20 h-20 bg-rose-200 rounded-full flex items-center justify-center text-3xl text-rose-700 font-bold shadow-inner">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500 text-sm">Terdaftar pada: {{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>

        {{-- 🔹 Informasi Akun --}}
        <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-md border border-rose-100/60">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Informasi Akun</h3>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-500 text-sm">Nama Lengkap</p>
                    <p class="text-lg font-medium text-gray-800">{{ $user->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Email</p>
                    <p class="text-lg font-medium text-gray-800">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Nomor Telepon</p>
                    <p class="text-lg font-medium text-gray-800">
                        {{ $user->phone ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 text-sm">Status Akun</p>
                    <span class="px-3 py-1 text-sm rounded-lg bg-rose-100 text-rose-700 font-semibold">
                        Aktif
                    </span>
                </div>
            </div>
        </div>

        {{-- 🔹 Riwayat Pesanan --}}
        <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-md border border-rose-100/60">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Pesanan</h3>

            @if($user->orders->isEmpty())
                <p class="text-gray-500">Pengguna ini belum memiliki pesanan.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-rose-100 bg-rose-50/60">
                                <th class="px-4 py-2">ID Pesanan</th>
                                <th class="px-4 py-2">Total</th>
                                <th class="px-4 py-2">Status</th>
                                <th class="px-4 py-2">Tanggal</th>
                                <th class="px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->orders as $order)
                                <tr class="border-b border-gray-100 hover:bg-rose-50 transition">
                                    <td class="px-4 py-2">#{{ $order->id }}</td>
                                    <td class="px-4 py-2">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span
                                            class="px-3 py-1 text-sm rounded-lg
                                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('admin.orders.details', ['id' => $order->id]) }}"
                                            class="text-rose-600 hover:underline">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- 🔹 Tombol Kembali --}}
        <a href="{{ route('admin.users.index') }}"
            class="inline-block px-5 py-2 bg-rose-600 text-white rounded-xl shadow hover:bg-rose-700 transition">
            ← Kembali
        </a>

    </div>
@endsection