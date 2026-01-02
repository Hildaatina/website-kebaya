<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $group->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 12px; }
        .header, .footer { text-align: center; }
        .header h1 { color: #d6336c; margin-bottom: 0; }
        .details, .items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details td { padding: 4px 8px; vertical-align: top; }
        .items th, .items td { border: 1px solid #ddd; padding: 8px; }
        .items th { background-color: #f9dfe4; }
        .total { text-align: right; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rumah Jahit Meri</h1>
        <p>Invoice #{{ str_pad($group->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <table class="details">
        <tr>
            <td>
                <strong>Pelanggan:</strong><br>
                {{ $group->user->name }}<br>
                {{ $group->user->email }}<br>
                {{ $group->alamat->detail ?? '-' }}
            </td>

            <td>
                <strong>Tanggal:</strong> {{ $group->created_at->format('d M Y') }}<br>
                <strong>Metode:</strong> {{ strtoupper($group->payment_method ?? '-') }}<br>
                <strong>Pengiriman:</strong> {{ $group->delivery_option == 'ambil_toko' ? 'Ambil di Toko' : 'Ekspedisi' }}<br>

                @if($group->delivery_option === 'ambil_toko')
                    <strong>{{ $group->payment_method === 'offline' ? 'Tanggal Pengukuran:' : 'Tanggal Pengambilan:' }}</strong> 
                    {{ $group->pickup_date ? \Carbon\Carbon::parse($group->pickup_date)->translatedFormat('d F Y') : 'Masih diproses' }}
                @else
                    <strong>Tanggal Pengiriman:</strong> 
                    {{ $group->shipped_at ? \Carbon\Carbon::parse($group->shipped_at)->translatedFormat('d F Y') : 'Menunggu pengiriman' }}<br>

                    <strong>Ongkir:</strong> 
                    {{ $group->ongkir ? 'Rp ' . number_format($group->ongkir, 0, ',', '.') : 'Masih diproses' }}<br>

                    {{-- ⭐ NOMOR RESI --}}
                    @php
                        $tracking = $group->orders->pluck('tracking_number')->filter()->first();
                    @endphp

                    <strong>Nomor Resi:</strong>
                    @if($tracking)
                        <span style="color: green; font-weight: bold;">{{ $tracking }}</span>
                    @else
                        <span style="color: #d67f00;">Belum tersedia</span>
                    @endif
                @endif
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Bahan</th>
                <th>Warna</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach($group->orders as $order)
                @php
                    // Gunakan order->price, atau jika kosong gunakan product->price
                    $harga = $order->price ?? ($order->product?->price ?? 0);
                    $productName = $order->product ? $order->product->name : 'Kebaya Custom';
                    $bahan = $order->bahan ?? '-';
                    $warna = $order->warna ?? '-';
                    $subtotal += $harga;
                @endphp
                <tr>
                    <td>{{ $productName }}</td>
                    <td>{{ $bahan }}</td>
                    <td>{{ $warna }}</td>
                    <td>Rp {{ number_format($harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p><strong>Subtotal:</strong> Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
        <p><strong>Ongkir:</strong> Rp {{ number_format($group->ongkir ?? 0, 0, ',', '.') }}</p>
        <h3>Total: Rp {{ number_format($subtotal + ($group->ongkir ?? 0), 0, ',', '.') }}</h3>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja di <strong>rumahjahitmeri</strong> 💖</p>
    </div>
</body>
</html>
