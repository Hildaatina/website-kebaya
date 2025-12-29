@extends('layouts.app')

@section('title', 'Keranjang — Rumah Jahit Meri')

@section('content')
<section class="bg-gradient-to-b from-white to-rose-50 py-20">
    <div class="max-w-7xl mx-auto px-6"
        x-data="{
            selectedOrders: [],
            selectedAddress: '{{ $defaultAddress->id ?? '' }}',
            showNewAddress: false,
            metodePembayaran: 'transfer_bank'
        }">

        {{-- 🛍️ Header --}}
        <h1 class="text-4xl font-[Playfair_Display] text-rose-600 mb-10 text-center">
            Keranjang Pesanan Anda
        </h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-3 rounded-lg mb-6 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->count() > 0)
            <form id="checkoutForm"
                  action="{{ route('cart.checkout') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- 📦 Daftar Pesanan --}}
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-14">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-3xl shadow-lg border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-500 relative"
                             :class="selectedOrders.includes({{ $order->id }}) ? 'ring-2 ring-rose-500 scale-[1.02]' : ''">

                            {{-- Checkbox - Selalu enabled --}}
                            <div class="absolute top-3 left-3 bg-white/80 p-1.5 rounded-full shadow-sm">
                                <input type="checkbox" name="orders[]" value="{{ $order->id }}" x-model="selectedOrders"
                                    class="w-5 h-5 text-rose-600 rounded focus:ring-rose-500">
                            </div>

                            {{-- Badge Custom atau Reguler --}}
                            @if(!$order->product_id)
                                <div class="absolute top-3 right-3 bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">
                                    🎨 Custom
                                </div>
                            @endif

                            {{-- Gambar Produk --}}
                            <div class="p-6 flex flex-col items-center">
                                <img src="{{ $order->display_image }}" alt="Gambar Kebaya"
                                     class="w-40 h-40 object-cover rounded-2xl border border-rose-100 shadow-sm mb-4">

                                @php
                                    $productName = $order->product ? $order->product->name : 'Kebaya Custom';
                                    $bahan = $order->bahan ?? 'Tidak ditentukan';
                                    $warna = $order->warna ?? 'Tidak ditentukan';
                                @endphp

                                <h3 class="text-lg font-semibold text-gray-800 text-center">
                                    {{ $productName }}
                                </h3>

                                <p class="text-rose-500 font-medium mb-1">{{ ucfirst($bahan) }} — {{ ucfirst($warna) }}</p>

                                {{-- Tampilkan Harga --}}
                                @if($order->price)
                                    <p class="text-2xl font-bold text-rose-600 mb-2">
                                        Rp {{ number_format($order->price, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-gray-600 font-semibold mb-2 text-sm">
                                        💰 Harga akan ditentukan admin
                                    </p>
                                @endif

                                <p class="text-gray-500 text-sm">
                                    Status:
                                    <span class="font-semibold text-orange-500">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </p>
                            </div>

                            <div class="bg-rose-50 py-3 text-center border-t border-rose-100 text-rose-600 font-medium">
                                Siap untuk Checkout 💳
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- 🧾 Checkout Section --}}
                <template x-if="selectedOrders.length > 0">
                    <div class="bg-white rounded-3xl shadow-xl p-10 border border-rose-100 transition-all duration-500">
                        <h2 class="text-2xl font-[Playfair_Display] text-rose-600 mb-6 text-center">
                            Submit Pesanan <span class="text-gray-700">(<span x-text="selectedOrders.length"></span> Pesanan)</span>
                        </h2>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                ℹ️ <strong>Catatan:</strong> Setelah submit, admin akan menentukan harga (untuk custom) dan ongkir. 
                                Anda bisa melakukan pembayaran setelah harga final ditentukan.
                            </p>
                        </div>

                        {{-- 📍 Pilih Alamat Pengiriman --}}
                        <div x-data="{ showNewAddress: false }">
                            <label class="block text-gray-700 font-medium mb-2">Pilih Alamat Pengiriman</label>

                            <select name="alamat_id" x-model="selectedAddress"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none text-sm mb-3">
                                @foreach($addresses as $address)
                                    <option value="{{ $address->id }}">
                                        {{ $address->label }} — {{ $address->detail }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button" @click="showNewAddress = !showNewAddress"
                                class="text-rose-600 hover:text-rose-700 text-sm underline">
                                + Tambah Alamat Baru
                            </button>

                            <div x-show="showNewAddress" x-transition class="mt-4">
                                <form action="{{ route('alamat.store') }}" method="POST">
                                    @csrf
                                    <textarea name="detail" rows="2"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none text-sm"
                                        placeholder="Masukkan alamat baru Anda..."></textarea>

                                    <button type="submit"
                                        class="mt-2 bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg text-sm">
                                        Simpan Alamat
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- 🚚 Pengiriman --}}
                        <div class="mb-8 mt-8">
                            <label class="block text-gray-700 font-medium mb-2">Metode Pengiriman</label>

                            <div class="flex flex-col md:flex-row gap-4">
                                <label class="flex items-center gap-2 border border-gray-300 rounded-lg px-4 py-2 cursor-pointer w-full md:w-1/2 hover:border-rose-400 transition">
                                    <input type="radio" name="delivery_option" value="ambil_toko" required
                                        class="text-rose-600 focus:ring-rose-500">
                                    <div>
                                        <span class="font-medium text-gray-800">Ambil di Toko</span>
                                        <p class="text-xs text-gray-500">Datang langsung ke toko Rumah Jahit Meri</p>
                                    </div>
                                </label>

                                <label class="flex items-center gap-2 border border-gray-300 rounded-lg px-4 py-2 cursor-pointer w-full md:w-1/2 hover:border-rose-400 transition">
                                    <input type="radio" name="delivery_option" value="ekspedisi" required
                                        class="text-rose-600 focus:ring-rose-500">
                                    <div>
                                        <span class="font-medium text-gray-800">Dikirim via Ekspedisi</span>
                                        <p class="text-xs text-gray-500">Kami kirim ke alamat Anda</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- 🧾 Tombol --}}
                        <div class="flex flex-col md:flex-row justify-between items-center mt-10 gap-4">
                            <div class="text-gray-700 text-sm">
                                Total pesanan dipilih:
                                <span class="font-semibold text-rose-600"
                                      x-text="selectedOrders.length + ' item'"></span>
                            </div>

                            <button type="submit"
                                class="bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white font-semibold py-3 px-10 rounded-full shadow-md hover:shadow-lg transition-all duration-300">
                                📤 Submit Pesanan
                            </button>
                        </div>

                    </div>
                </template>

            </form>
        @else
            {{-- ❌ Jika Keranjang Kosong --}}
            <div class="text-center py-20 text-gray-500">
                <i class="fa-solid fa-cart-shopping text-5xl mb-4 text-rose-300"></i>
                <p class="text-lg">Belum ada pesanan.</p>
                <a href="{{ route('koleksi.index') }}"
                    class="inline-block mt-6 bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:shadow-lg transition">
                    ✨ Lihat Koleksi
                </a>
            </div>
        @endif

    </div>
</section>
@endsection
