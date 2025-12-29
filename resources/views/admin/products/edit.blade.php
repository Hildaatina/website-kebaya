@extends('layouts.admin')

@section('title', 'Edit Produk — Admin')
@section('page-title', '✏️ Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl shadow-md border border-rose-100 p-8 hover:shadow-lg transition-all">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 border border-green-200 px-4 py-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-rose-500 outline-none">
                @error('name') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-rose-500 outline-none">
                @error('price') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-rose-500 outline-none">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Gambar Produk</label>
                <input type="file" name="image" accept="image/*"
                    class="block w-full border border-gray-300 rounded-xl p-2 cursor-pointer focus:ring-2 focus:ring-rose-500 outline-none">
                
                @if($product->image)
                    <div class="mt-3">
                        <p class="text-gray-600 text-sm mb-1">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded-lg border">
                    </div>
                @endif

                @error('image') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.products.index') }}" 
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg font-semibold transition">
                   ← Batal
                </a>
                <button type="submit" 
                        class="bg-gradient-to-r from-rose-600 to-rose-500 text-white px-6 py-2.5 rounded-lg font-semibold hover:shadow-lg transition">
                    💾 Update Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
