@extends('layouts.admin')

@section('title', 'Detail Pesanan — Admin')
@section('page-title', '📦 Detail Pesanan Aktif')

@section('content')

{{-- SECTION: Order Groups (Existing Code) --}}
<div class="space-y-10">
    @forelse ($groups as $group)
        <div class="bg-white rounded-3xl shadow-lg border border-rose-100 overflow-hidden hover:shadow-2xl transition-all duration-500">
            
            {{-- HEADER INFO --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-gradient-to-r from-rose-50 to-white px-6 py-4 border-b border-rose-100">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-1">
                        Pesanan dari {{ $group->user->name }}
                        @if($group->payment_method === 'offline')
                            <span class="ml-2 px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">
                                🏠 CUSTOM OFFLINE
                            </span>
                        @endif
                    </h3>
                    <p class="text-sm text-gray-600">Tanggal: <span class="font-medium">{{ $group->created_at->format('d M Y') }}</span></p>
                    <p class="text-sm text-gray-600">Metode: <span class="font-medium">{{ strtoupper($group->payment_method) }}</span></p>
                    <p class="text-sm text-gray-600">Pengiriman: <span class="font-medium">{{ ucfirst($group->delivery_option) }}</span></p>

                     {{-- ⬇➡ ALAMAT BARU --}}
    @php
        $alamatPesanan = $group->orders->first()?->alamat ?? null;
    @endphp

    @if($alamatPesanan)
        <p class="text-sm text-gray-600">
            📍 Alamat: <span class="font-medium">{{ $alamatPesanan }}</span>
        </p>
    @endif
                </div>

                {{-- STATUS BADGE --}}
                <span class="mt-3 md:mt-0 px-4 py-1.5 rounded-full text-sm font-semibold tracking-wide
                    {{ match($group->status) {
                        'terkonfirmasi' => 'bg-green-100 text-green-700',
                        'dikirim'       => 'bg-orange-100 text-orange-700',
                        'selesai'       => 'bg-blue-100 text-blue-700',
                        default         => 'bg-yellow-100 text-yellow-700'
                    } }}">
                    {{ ucfirst($group->status) }}
                </span>
            </div>


            {{-- PRODUK DALAM GRUP --}}
            <div class="grid md:grid-cols-2 gap-6 p-6">
                @foreach ($group->orders as $order)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 p-4 bg-rose-50/60 border border-rose-100 rounded-2xl shadow-sm hover:shadow-md transition">
                        @php
                            $imagePath = $order->product?->image
                                ? asset('storage/' . $order->product->image)
                                : ($order->custom_image
                                    ? asset('storage/' . $order->custom_image)
                                    : asset('images/default-kebaya.jpg'));
                        @endphp

                        {{-- GAMBAR --}}
                        <img src="{{ $imagePath }}" class="w-28 h-28 object-cover rounded-2xl border border-rose-200 shadow-sm">

                        {{-- DETAIL --}}
                        <div class="flex-1 text-sm text-gray-700 space-y-1">
                            <h4 class="text-base font-semibold text-gray-800">
                                {{ $order->product->name ?? 'Kebaya Custom' }}
                            </h4>

                            {{-- Tampilkan warna dan bahan hanya untuk non-offline orders --}}
                            @if($group->payment_method !== 'offline')
                                <p><strong>Warna:</strong> {{ $order->warna ?? '-' }}</p>
                                <p><strong>Bahan:</strong> {{ $order->bahan ?? '-' }}</p>
                            @endif

                            @if($group->payment_method == 'offline')
                            @php
                                // Parse catatan untuk mendapatkan data custom offline
                                $catatan = $order->catatan ?? '';
                                $offlineData = [
                                    'nama' => null,
                                    'phone' => null,
                                    'email' => null,
                                    'waktu_kunjungan' => null,
                                    'catatan_tambahan' => null,
                                ];
                                
                                // Extract data dari catatan
                                if (preg_match('/Nama:\s*(.+)/i', $catatan, $m)) {
                                    $offlineData['nama'] = trim($m[1]);
                                }
                                if (preg_match('/Phone:\s*(.+)/i', $catatan, $m)) {
                                    $offlineData['phone'] = trim($m[1]);
                                }
                                if (preg_match('/Email:\s*(.+)/i', $catatan, $m)) {
                                    $offlineData['email'] = trim($m[1]);
                                }
                                if (preg_match('/Waktu Kunjungan:\s*(.+)/i', $catatan, $m)) {
                                    $offlineData['waktu_kunjungan'] = trim($m[1]);
                                }
                                if (preg_match('/Catatan Tambahan:\s*(.+)/is', $catatan, $m)) {
                                    $offlineData['catatan_tambahan'] = trim($m[1]);
                                }
                            @endphp
                            <div class="space-y-2 text-sm text-gray-700">
                                    <p><strong>Nama:</strong> {{ $offlineData['nama'] ?? $group->user->name }}</p>
                                    <p><strong>Email:</strong> {{ $offlineData['email'] ?? $group->user->email }}</p>
                                    <p><strong>Telepon:</strong> {{ $offlineData['phone'] ?? $group->user->phone ?? '-' }}</p>
                                    @if($offlineData['waktu_kunjungan'])
                                        <p><strong>Jadwal Kunjungan (Pengukuran):</strong> {{ $offlineData['waktu_kunjungan'] }}</p>
                                    @endif
                                    @if($offlineData['catatan_tambahan'] && $offlineData['catatan_tambahan'] !== '-')
                                        <p><strong>Catatan:</strong> {{ $offlineData['catatan_tambahan'] }}</p>
                                    @endif
                            </div>
                            @endif

                            {{-- DETAIL CUSTOM (Jangan tampilkan untuk offline orders) --}}
                            @if(!$order->product && $group->payment_method !== 'offline')
                                <div class="mt-2 grid grid-cols-2 gap-x-4 text-xs text-gray-600">
                                    <p><strong>Lebar Punggung:</strong> {{ $order->lebar_punggung }} cm</p>
                                    <p><strong>Keliling Badan:</strong> {{ $order->keliling_badan }} cm</p>
                                    <p><strong>Panjang Pinggang:</strong> {{ $order->panjang_pinggang }} cm</p>
                                    <p><strong>Keliling Pinggang:</strong> {{ $order->keliling_pinggang }} cm</p>
                                    <p><strong>Keliling Pinggul:</strong> {{ $order->keliling_pinggul }} cm</p>
                                    <p><strong>Panjang Baju:</strong> {{ $order->panjang_baju }} cm</p>
                                    <p><strong>Panjang Tangan:</strong> {{ $order->panjang_tangan }} cm</p>
                                </div>

                                @if($order->catatan)
                                    <p class="mt-2 text-xs text-rose-600 italic">📝 {{ $order->catatan }}</p>
                                @endif
                            @endif

                            {{-- Tampilkan Harga (Tanpa Form Edit) --}}
                            @if($order->price)
                                <p class="mt-2 text-green-600 font-semibold text-sm">
                                    💵 Harga: Rp {{ number_format($order->price, 0, ',', '.') }}
                                </p>
                            @else
                                <p class="mt-2 text-yellow-600 font-semibold text-sm">
                                    ⚠️ Harga belum ditentukan
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>


            {{-- RINGKASAN HARGA --}}
            @php
                $subtotal = $group->orders->sum(fn($order) => $order->price ?? 0);
                $ongkir = $group->ongkir ?? 0;
                $total = $subtotal + $ongkir;
                $isOffline = $group->payment_method === 'offline';
            @endphp
            <div class="bg-rose-50 p-6 border-t border-rose-100 text-sm text-gray-700">
                {{-- FORM INPUT HARGA UNTUK OFFLINE --}}
                @if($isOffline)
                    @php
                        $allHavePrice = $group->orders->every(fn($o) => $o->price !== null && $o->price > 0);
                    @endphp
                    @if(!$allHavePrice)
                        <div class="mb-6 p-4 bg-purple-50 border border-purple-200 rounded-lg">
                            <p class="font-semibold text-purple-800 mb-3">💰 Input Harga Pesanan</p>
                            @foreach($group->orders as $order)
                                @if(!$order->price)
                                    <form action="{{ route('admin.orders.updateCustomPrice', $order->id) }}" method="POST" class="flex items-center gap-3">
                                        @csrf
                                        <label class="text-sm text-gray-700">Harga:</label>
                                        <input type="number" name="price" value="{{ $order->price ?? '' }}" 
                                            placeholder="Masukkan harga (Rp)"
                                            class="flex-1 border border-purple-300 rounded-lg px-3 py-2 text-sm max-w-xs">
                                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                            Simpan
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    @endif
                @endif

                <div class="grid sm:grid-cols-3 gap-6 mb-4">
                    <div>
                        <p class="font-semibold">Subtotal Produk:</p>
                        @if($subtotal > 0)
                            <p>Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                        @else
                            <p class="text-gray-400">-</p>
                        @endif
                    </div>

                    <div>
                        <p class="font-semibold">Ongkir:</p>
                        @if($group->ongkir !== null)
                            <p>Rp {{ number_format($ongkir, 0, ',', '.') }}</p>
                        @else
                            <p class="text-gray-400">-</p>
                        @endif
                    </div>

                    <div>
                        <p class="font-semibold">Total:</p>
                        @if($total > 0)
                            <p class="text-lg font-bold text-rose-600">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                        @else
                            <p class="text-gray-400">-</p>
                        @endif
                    </div>
                </div> 

                {{-- Nomor Resi & Tanggal Pengiriman untuk Ekspedisi --}}
                @if($group->delivery_option === 'ekspedisi')
                    <div class="mt-3 pt-3 border-t border-rose-200">
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div>
                                <p class="font-semibold">📦 Nomor Resi:</p>
                                @php
                                    $resi = $group->orders->pluck('tracking_number')->filter()->first();
                                @endphp

                                @if($resi)
                                    <p class="text-green-700 font-semibold text-base mt-1">
                                        {{ $resi }}
                                    </p>
                                @else
                                    <p class="text-gray-400 mt-1">-</p>
                                @endif
                            </div>

                            <div>
                                <p class="font-semibold">📅 Tanggal Jadi:</p>
                                @if($group->tanggal_jadi)
                                    <p class="text-green-700 font-semibold text-base mt-1">
                                        {{ \Carbon\Carbon::parse($group->tanggal_jadi)->translatedFormat('d F Y') }}
                                    </p>
                                @else
                                    <p class="text-gray-400 mt-1">-</p>
                                @endif
                            </div>

                            <div>
                                <p class="font-semibold">🚚 Tanggal Pengiriman:</p>
                                @if($group->shipped_at)
                                    <p class="text-green-700 font-semibold text-base mt-1">
                                        {{ \Carbon\Carbon::parse($group->shipped_at)->translatedFormat('d F Y, H:i') }}
                                    </p>
                                @else
                                    <p class="text-gray-400 mt-1">-</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Tanggal Pengambilan untuk Ambil Toko --}}
                @if($group->delivery_option === 'ambil_toko')
                    <div class="mt-3 pt-3 border-t border-rose-200">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <p class="font-semibold">📅 Tanggal Jadi:</p>
                                @if($group->tanggal_jadi)
                                    <p class="text-green-700 font-semibold text-base mt-1">
                                        {{ \Carbon\Carbon::parse($group->tanggal_jadi)->translatedFormat('d F Y') }}
                                    </p>
                                @else
                                    <p class="text-gray-400 mt-1">-</p>
                                @endif
                            </div>

                            <div>
                                @if($group->payment_method === 'offline')
                                    <p class="font-semibold">📅 Tanggal Pengukuran:</p>
                                @else
                                    <p class="font-semibold">📅 Tanggal Pengambilan:</p>
                                @endif
                                @if($group->pickup_date)
                                    <p class="text-green-700 font-semibold text-base mt-1">
                                        {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}
                                    </p>
                                @else
                                    <p class="text-gray-400 mt-1">-</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>




            {{-- FORM UPDATE TANGGAL & RESI (Sesuai Jenis Pengiriman) --}}
            <div class="p-6 bg-white border-t border-rose-100">
                <div class="grid md:grid-cols-2 gap-6">
                    {{-- FORM TANGGAL JADI (Untuk semua jenis pengiriman) --}}
                    <div class="space-y-2">
                        <form action="{{ route('admin.orders.updateTanggalJadi', $group->id) }}" method="POST" class="space-y-2">
                            @csrf
                            <label class="text-sm font-medium text-gray-700">📅 Tanggal Jadi <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                <input type="date" name="tanggal_jadi" 
                                    value="{{ $group->tanggal_jadi ? \Carbon\Carbon::parse($group->tanggal_jadi)->format('Y-m-d') : '' }}"
                                    required
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    Simpan
                                </button>
                            </div>
                            @if($group->tanggal_jadi)
                                <p class="text-green-600 text-xs">✅ Tanggal: {{ \Carbon\Carbon::parse($group->tanggal_jadi)->translatedFormat('d F Y') }}</p>
                            @else
                                <p class="text-yellow-600 text-xs">ℹ️ Tanggal produksi selesai / produk siap dikirim/diambil</p>
                            @endif
                        </form>
                    </div>

                    {{-- AMBIL TOKO: Form Tanggal Pengambilan (Hanya untuk NON-OFFLINE) --}}
                    @if($group->delivery_option === 'ambil_toko')
                        @if($group->payment_method === 'offline')
                            {{-- Pesanan Offline: Hanya Info --}}
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <p class="text-purple-800 font-semibold text-sm">🏠 Pengukuran di Toko</p>
                                <p class="text-purple-700 text-xs mt-1">Customer akan datang ke toko untuk konsultasi dan pengukuran kebaya.</p>
                                @if($group->pickup_date)
                                    <p class="text-purple-700 text-xs mt-2">📅 Jadwal kunjungan untuk pengukuran: <strong>{{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y, H:i') }}</strong></p>
                                @endif
                            </div>
                        @else
                            {{-- Pesanan Online: Form Tanggal Pengambilan WAJIB --}}
                            <div class="space-y-2">
                                <form action="{{ route('admin.orders.updatePickupDate', $group->id) }}" method="POST" class="space-y-2">
                                    @csrf
                                    <label class="text-sm font-medium text-gray-700">📅 Tanggal Pengambilan <span class="text-red-500">*</span></label>
                                    <div class="flex gap-2">
                                        <input type="date" name="pickup_date" 
                                            value="{{ $group->pickup_date ? \Carbon\Carbon::parse($group->pickup_date)->format('Y-m-d') : '' }}"
                                            required
                                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                            Simpan
                                        </button>
                                    </div>
                                    @if($group->pickup_date)
                                        <p class="text-green-600 text-xs">✅ Tanggal: {{ \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') }}</p>
                                    @else
                                        <p class="text-red-600 text-xs">⚠️ Wajib diisi sebelum pesanan bisa ditandai diambil</p>
                                    @endif
                                </form>
                            </div>
                            
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <p class="text-blue-800 font-semibold text-sm">ℹ️ Ambil di Toko</p>
                                <p class="text-blue-700 text-xs mt-1">Customer akan mengambil pesanan langsung di toko.</p>
                            </div>
                        @endif
                    @endif

                    {{-- EKSPEDISI: Hanya Nomor Resi --}}
                    @if($group->delivery_option === 'ekspedisi')
                        @php
                            $firstOrder = $group->orders->first();
                        @endphp
                        
                        <form action="{{ route('admin.orders.updateTrackingNumber', $firstOrder->id) }}" method="POST" class="space-y-2">
                            @csrf
                            <label class="text-sm font-medium text-gray-700">📦 Nomor Resi Pengiriman</label>
                            <input type="text" name="tracking_number"
                                   value="{{ old('tracking_number', $firstOrder->tracking_number) }}"
                                   placeholder="Masukkan nomor resi"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold shadow">
                                Simpan Resi
                            </button>
                            @if($firstOrder->tracking_number)
                                <p class="text-green-600 text-xs">✅ Nomor resi: {{ $firstOrder->tracking_number }}</p>
                            @endif
                        </form>

                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                            <p class="text-orange-800 font-semibold text-sm">📦 Dikirim via Ekspedisi</p>
                            <p class="text-orange-700 text-xs mt-1">Pesanan akan dikirim ke alamat customer.</p>
                        </div>
                    @endif
                </div>
            </div>


            {{-- TOMBOL AKSI ADMIN --}}
            <div class="p-6 border-t bg-gradient-to-r from-blue-50 to-white text-right space-x-2">

                {{-- EKSPEDISI → TANDAI DIKIRIM --}}
                @if($group->delivery_option === 'ekspedisi' && $group->status === 'terkonfirmasi')
                <form action="{{ route('admin.orders.markAsSent', $group->id) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow">
                        🚚 Tandai Sudah Dikirim
                    </button>
                </form>
                @endif

                {{-- AMBIL TOKO → TANDAI DIAMBIL --}}
                @if($group->delivery_option === 'ambil_toko' && $group->status === 'terkonfirmasi')
                    @php
                        $canMarkPicked = $group->payment_method === 'offline' || $group->pickup_date !== null;
                    @endphp
                    
                    @if($canMarkPicked)
                        <form action="{{ route('admin.orders.markAsPicked', $group->id) }}" method="POST" class="inline">
                            @csrf
                            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow">
                                ✅ Tandai Sudah Diambil
                            </button>
                        </form>
                    @else
                        <button disabled class="bg-gray-400 text-white px-6 py-2.5 rounded-lg font-semibold shadow cursor-not-allowed opacity-60">
                            ✅ Tandai Sudah Diambil
                        </button>
                        <p class="text-red-600 text-xs mt-2">⚠️ Isi tanggal pengambilan terlebih dahulu</p>
                    @endif
                @endif

            </div>

        </div>
    @empty
        <div class="text-center py-20 text-gray-500">
            <i class="fa-solid fa-box text-5xl mb-4 text-rose-300"></i>
            <p class="text-lg">Belum ada pesanan yang dikonfirmasi.</p>
        </div>
    @endforelse
</div>
@endsection
