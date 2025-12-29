@extends('layouts.admin')

@section('title', 'Produk — Admin')
@section('page-title', '👗 Daftar Produk')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-semibold text-gray-800">Semua Produk</h2>
    <a href="{{ route('admin.products.create') }}" 
       class="bg-gradient-to-r from-rose-600 to-rose-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md hover:shadow-lg hover:scale-[1.02] transition-all">
        <i class="fa-solid fa-plus mr-2"></i> Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-3 rounded-lg mb-6 shadow-sm">
        {{ session('success') }}
    </div>
@endif

@if($products->count() > 0)
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($products as $product)
            <div class="bg-white border border-rose-100 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group">
                {{-- Gambar Produk --}}
                <div class="relative">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-kebaya.jpg') }}" 
                         alt="{{ $product->name }}"
                         class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute top-3 right-3 bg-white/80 backdrop-blur-sm rounded-full px-3 py-1 text-xs font-semibold text-rose-600 shadow-sm">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                </div>

                {{-- Detail Produk --}}
                <div class="p-5 space-y-3">
                    <h3 class="font-semibold text-gray-800 text-lg leading-tight truncate">{{ $product->name }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-2 min-h-[40px]">
                        {{ $product->description ?? 'Tidak ada deskripsi' }}
                    </p>

                    <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('admin.products.edit', $product->id) }}" 
                           class="inline-flex items-center gap-1 text-sm text-blue-600 font-medium hover:text-blue-700 transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>

                        {{-- Tombol Delete --}}
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center gap-1 text-sm text-red-600 font-medium hover:text-red-700 transition">
                                <i class="fa-solid fa-trash-can"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-24 text-gray-500">
        <i class="fa-solid fa-box-open text-6xl mb-4 text-rose-300"></i>
        <p class="text-lg font-medium">Belum ada produk yang ditambahkan.</p>
        <a href="{{ route('admin.products.create') }}" 
           class="inline-block mt-6 bg-gradient-to-r from-rose-600 to-rose-500 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
           ✨ Tambah Produk Sekarang
        </a>
    </div>
@endif
@endsection
