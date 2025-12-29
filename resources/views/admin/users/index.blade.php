@extends('layouts.admin')

@section('title', 'Pengguna — Admin')
@section('page-title', 'Daftar Pengguna')

@section('content')
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-rose-50 text-rose-600 uppercase text-xs font-semibold">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Tanggal Daftar</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-gray-100 hover:bg-rose-50 transition">
                        <td class="px-6 py-3">{{ $user->name }}</td>
                        <td class="px-6 py-3">{{ $user->email }}</td>
                        <td class="px-6 py-3">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-3">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                                class="text-rose-600 hover:text-rose-700 font-semibold">
                                Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection