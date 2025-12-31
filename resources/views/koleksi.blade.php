@extends('layouts.app')

@section('title', 'Koleksi Kebaya — Desain & Custom Elegan')

@section('content')
<section class="bg-gradient-to-b from-white to-rose-50 py-24">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-4xl md:text-5xl font-[Playfair_Display] text-rose-600 mb-4 tracking-tight">
            Koleksi Kebaya
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto mb-14 text-lg">
            Temukan koleksi kebaya eksklusif kami atau buat pesanan custom sesuai ukuran dan preferensi Anda.
        </p>

        <div class="grid md:grid-cols-3 gap-10">
            {{-- PRODUK BIASA --}}
            @foreach($products as $product)
                <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl border border-rose-100 transition-all duration-500 group">
                    <img src="{{ asset('storage/' . $product->image) }}"
                        class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="p-6 text-left">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                        <p class="text-rose-600 font-medium mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-gray-600 text-sm mb-4">{{ $product->description }}</p>
                        <button 
                            onclick="openForm({{ $product->id }}, '{{ $product->name }}', false, null)"
                            class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white px-6 py-2 rounded-full font-medium shadow-md hover:shadow-xl transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-9 13V5"/>
                            </svg>
                            Pesan Sekarang
                        </button>
                    </div>
                </div>
            @endforeach

            {{-- CARD KHUSUS: PESAN CUSTOM --}}
            <div class="bg-gradient-to-br from-rose-600 to-rose-500 text-white rounded-3xl flex flex-col justify-center items-center p-10 shadow-xl hover:shadow-2xl transition duration-500 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/marble-pattern.png')] bg-cover"></div>
                <h3 class="text-3xl font-[Playfair_Display] mb-4 z-10">Ingin Desain Kebaya Custom?</h3>
                <p class="text-rose-100 mb-6 max-w-sm z-10">
                    Upload model kebaya Anda sendiri, pilih bahan dan warna favorit, dan isi ukuran tubuh Anda.
                    Kami akan wujudkan kebaya impian Anda dengan sempurna 💫
                </p>
                
                {{-- Tombol Custom Online & Offline --}}
                <div class="z-10 flex flex-col gap-3 w-full justify-center">
                    <button onclick="openForm(null, 'Kebaya Custom', true, 'online')" 
                        class="bg-white text-rose-600 px-6 py-3 rounded-full text-base font-semibold hover:bg-rose-100 transition-all duration-300 shadow-lg hover:shadow-rose-300/40 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Custom Online
                    </button>

                    atau
                    
                    <button onclick="openOfflineForm()"  
                       class="bg-white text-rose-600 px-6 py-3 rounded-full text-base font-semibold hover:bg-rose-100 transition-all duration-300 shadow-lg hover:shadow-rose-300/40 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Custom Offline
                    </button>
                    
                    @guest
                    <p class="text-xs text-rose-100 mt-2">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Login diperlukan untuk custom offline
                    </p>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MODAL FORM PEMESANAN --}}
<div id="formModal" class="fixed inset-0 bg-black/50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 p-8 relative overflow-y-auto max-h-[90vh]">
        <button onclick="closeForm()" class="absolute top-3 right-3 text-gray-500 hover:text-rose-600 transition">
            ✕
        </button>

        <h3 id="formTitle" class="text-2xl font-[Playfair_Display] text-rose-600 mb-6 text-center">Pesanan Kebaya</h3>

        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('koleksi.order') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-5 text-left">
            @csrf
            <input type="hidden" name="product_id" id="product_id">

            {{-- Upload gambar hanya muncul jika custom --}}
            <div class="md:col-span-2" id="uploadWrapper" style="display:none;">
                <label class="block text-gray-700 font-medium mb-1">Upload Desain Kebaya Anda</label>
                <input type="file" name="custom_image" id="custom_image" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none"
                    onchange="validateImageSize(this, 5)">
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, max 5MB</p>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Warna</label>
                <input type="text" name="warna"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none" required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Bahan</label>
                <select name="bahan" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none" required>
                    <option value="">-- Pilih Bahan --</option>
                    <option>Satin Roberto Cavalli</option>
                    <option>Satin Silk</option>
                    <option>Satin Velvet</option>
                    <option>Maxmara</option>
                    <option>Brokat</option>
                </select>
            </div>

            {{-- Ukuran --}}
            @foreach ([
                'lebar_punggung' => 'Lebar Punggung (cm)',
                'keliling_badan' => 'Keliling Badan (cm)',
                'panjang_pinggang' => 'Panjang Pinggang (cm)',
                'keliling_pinggang' => 'Keliling Pinggang (cm)',
                'keliling_pinggul' => 'Keliling Pinggul (cm)',
                'panjang_baju' => 'Panjang Baju (cm)',
                'panjang_tangan' => 'Panjang Tangan (cm)',
            ] as $name => $label)
                <div>
                    <label class="block text-gray-700 font-medium mb-1">{{ $label }}</label>
                    <input type="number" name="{{ $name }}" step="0.1"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none" required>
                </div>
            @endforeach

            {{-- Catatan Pesanan --}}
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-medium mb-1">Catatan Pesanan (Opsional)</label>
                <textarea name="catatan" id="catatanPesanan" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none text-sm"
                    placeholder="Contoh: Tolong tambahkan payet di bagian leher atau gunakan lining lembut..."></textarea>
            </div>

            <div class="md:col-span-2 text-center mt-4">
                <button type="submit"
                    class="bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition">
                    Kirim Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL FORM OFFLINE - SIMPAN KE DATABASE --}}
<div id="formOfflineModal" class="fixed inset-0 bg-black/50 hidden justify-center items-center z-50 overflow-y-auto py-8">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 p-8 relative my-auto max-h-[90vh] overflow-y-auto">
        <button onclick="closeOfflineForm()" class="absolute top-3 right-3 text-gray-500 hover:text-rose-600 transition text-2xl">
            ✕
        </button>

        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <h3 class="text-2xl font-[Playfair_Display] text-rose-600 mb-2">Custom Offline di Toko</h3>
            <p class="text-gray-600 text-sm">Kunjungi toko kami untuk konsultasi langsung dan pengukuran akurat</p>
        </div>

        <form action="{{ route('koleksi.order.offline') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Upload Foto Kebaya (Ringkas) --}}
            <div class="flex flex-col items-center mb-2">
                <input type="file" name="foto_desain" id="offline_foto" accept="image/*" required class="hidden" onchange="validateImageSize(this, 5); previewOfflineImage(this);">
                <label for="offline_foto" class="cursor-pointer flex flex-col items-center w-full">
                    <div id="imagePreviewContainer" class="hidden mb-2 w-full flex justify-center">
                        <img id="imagePreview" class="max-h-32 max-w-full rounded-lg border border-rose-200 object-contain">
                    </div>
                    <div id="imagePreviewText" class="hidden text-xs text-green-600 font-medium text-center mb-2">
                        ✓ Foto dipilih - Klik untuk ganti
                    </div>
                    <div id="uploadPrompt" class="flex flex-col items-center">
                        <button type="button" class="bg-rose-100 hover:bg-rose-200 text-rose-600 rounded-full p-4 shadow transition flex items-center justify-center" style="outline: none; border: none;">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </button>
                        <span class="text-xs text-rose-600 mt-1">Upload Foto <span class="text-red-500">*</span></span>
                        <span class="text-[10px] text-gray-400">JPG, PNG, max 5MB</span>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none"
                    placeholder="Masukkan nama lengkap Anda">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input type="tel" name="phone" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none"
                    placeholder="Contoh: 081234567890">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email (Opsional)</label>
                <input type="email" name="email"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none"
                    placeholder="email@example.com">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Waktu Kunjungan yang Diinginkan</label>
                <input type="datetime-local" name="waktu_kunjungan"
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none">
                <p class="text-xs text-gray-500 mt-1">Pilih tanggal dan waktu kunjungan Anda</p>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-500 outline-none text-sm"
                    placeholder="Contoh: Ingin desain seperti pada gambar tertentu, preferensi warna, dll..."></textarea>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-700 hover:to-rose-600 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition flex items-center justify-center gap-2">
                    Kirim Pesanan
                </button>
            </div>
        </form>
    </div>
</div>


<script>
function openForm(productId, productName, isCustom, customType = null) {
    // Cek login untuk semua pemesanan
    @guest
        alert('Anda harus login terlebih dahulu untuk membuat pesanan.');
        window.location.href = '{{ route("login") }}';
        return;
    @endguest

    const modal = document.getElementById('formModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('formTitle').textContent = isCustom 
        ? 'Pesan Kebaya Custom' 
        : 'Pesan ' + productName;

    document.getElementById('product_id').value = productId || '';

    // Tampilkan kolom upload hanya untuk custom
    document.getElementById('uploadWrapper').style.display = isCustom ? 'block' : 'none';

    // Set keterangan otomatis berdasarkan jenis custom
    const catatanTextarea = document.getElementById('catatanPesanan');
    if (customType === 'online') {
        catatanTextarea.value = '🌐 Custom secara Online\n\n';
        catatanTextarea.placeholder = 'Tambahkan catatan lainnya di sini...';
    } else if (customType === 'offline') {
        catatanTextarea.value = '🏠 Custom secara Offline (Datang ke Toko)\n\n';
        catatanTextarea.placeholder = 'Tambahkan catatan lainnya di sini...';
    } else {
        catatanTextarea.value = '';
        catatanTextarea.placeholder = 'Contoh: Tolong tambahkan payet di bagian leher atau gunakan lining lembut...';
    }
}

function closeForm() {
    const modal = document.getElementById('formModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    // Reset form
    document.getElementById('catatanPesanan').value = '';
}

// Fungsi untuk form offline
function openOfflineForm() {
    // Cek apakah user sudah login
    @guest
        alert('Anda harus login terlebih dahulu untuk membuat pesanan custom offline.');
        window.location.href = '{{ route("login") }}';
        return;
    @endguest
    
    // Tutup modal online jika terbuka
    const onlineModal = document.getElementById('formModal');
    if (onlineModal) {
        onlineModal.classList.add('hidden');
        onlineModal.classList.remove('flex');
    }
    const modal = document.getElementById('formOfflineModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeOfflineForm() {
    const modal = document.getElementById('formOfflineModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    // Tidak reset form/file agar file input tetap ada jika modal ditutup sementara
}

// Preview gambar yang diupload
function previewOfflineImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').classList.remove('hidden');
            document.getElementById('imagePreviewText').classList.remove('hidden');
            document.getElementById('uploadPrompt').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Validasi ukuran file
function validateImageSize(input, maxSizeMB) {
    if (input.files && input.files[0]) {
        const fileSize = input.files[0].size / 1024 / 1024; // Convert to MB
        if (fileSize > maxSizeMB) {
            alert('Ukuran file terlalu besar! Maksimal ' + maxSizeMB + 'MB. Ukuran file Anda: ' + fileSize.toFixed(2) + 'MB');
            input.value = ''; // Reset input
            return false;
        }
    }
    return true;
}

// Auto-open modal jika ada validation error
@if ($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('formModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });
@endif
</script>
@endsection
