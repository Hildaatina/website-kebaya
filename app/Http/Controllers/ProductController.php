<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Tampilkan halaman koleksi kebaya
     */
    public function index()
    {
        $products = Product::latest()->get();
        return view('koleksi', compact('products'));
    }

    /**
     * Simpan pesanan baru (produk atau custom)
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'warna' => 'required|string|max:100',
            'bahan' => 'required|string|max:100',
            'custom_image' => 'nullable|image|max:5120',
            'lebar_punggung' => 'required|numeric',
            'keliling_badan' => 'required|numeric',
            'panjang_pinggang' => 'required|numeric',
            'keliling_pinggang' => 'required|numeric',
            'keliling_pinggul' => 'required|numeric',
            'panjang_baju' => 'required|numeric',
            'panjang_tangan' => 'required|numeric',
            'catatan' => 'nullable|string',
        ]);

        $customImagePath = null;
        if ($request->hasFile('custom_image')) {
            $customImagePath = $request->file('custom_image')->store('uploads/custom', 'public');
        }

        // Jika produk reguler, ambil harga dari produk
        $price = null;
        if ($request->product_id) {
            $product = Product::find($request->product_id);
            $price = $product ? $product->price : null;
        }
        // Jika custom (product_id null), price tetap null, admin akan set nanti

        \App\Models\Order::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id, // bisa null untuk custom
            'custom_image' => $customImagePath,
            'warna' => $request->warna,
            'bahan' => $request->bahan,
            'lebar_punggung' => $request->lebar_punggung,
            'keliling_badan' => $request->keliling_badan,
            'panjang_pinggang' => $request->panjang_pinggang,
            'keliling_pinggang' => $request->keliling_pinggang,
            'keliling_pinggul' => $request->keliling_pinggul,
            'panjang_baju' => $request->panjang_baju,
            'panjang_tangan' => $request->panjang_tangan,
            'catatan' => $request->catatan,
            'price' => $price, // Set harga jika produk reguler
            'status' => 'belum dibayar',
        ]);

        return redirect()->route('cart.index')->with('success', 'Pesanan berhasil ditambahkan ke keranjang!');
    }

    /**
     * Simpan pesanan custom offline (langsung ke database, bukan WhatsApp)
     */
    public function storeOfflineOrder(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'waktu_kunjungan' => 'nullable', // Terima format apapun
            'catatan' => 'nullable|string',
            'foto_desain' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ]);

        // Upload foto desain
        $fotoPath = null;
        if ($request->hasFile('foto_desain')) {
            $fotoPath = $request->file('foto_desain')->store('offline-designs', 'public');
        }

        // Konversi waktu_kunjungan
        $waktuKunjungan = null;
        if ($request->waktu_kunjungan) {
            try {
                $waktuKunjungan = \Carbon\Carbon::parse($request->waktu_kunjungan)->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $waktuKunjungan = null;
            }
        }

        // Format waktu untuk catatan
        $waktuKunjunganText = $waktuKunjungan 
            ? \Carbon\Carbon::parse($waktuKunjungan)->translatedFormat('l, d F Y - H:i')
            : '-';

        // Buat order dengan status khusus untuk offline
        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => null, // Custom offline tidak punya product_id
            'custom_image' => $fotoPath,
            'warna' => null, // Akan ditentukan saat konsultasi
            'bahan' => null, // Akan ditentukan saat konsultasi
            'lebar_punggung' => 0,
            'keliling_badan' => 0,
            'panjang_pinggang' => 0,
            'keliling_pinggang' => 0,
            'keliling_pinggul' => 0,
            'panjang_baju' => 0,
            'panjang_tangan' => 0,
            'catatan' => "🏠 CUSTOM OFFLINE\n\n" .
                        "Nama: {$request->nama}\n" .
                        "Phone: {$request->phone}\n" .
                        ($request->email ? "Email: {$request->email}\n" : "") .
                        "Waktu Kunjungan: {$waktuKunjunganText}\n" .
                        "\nCatatan Tambahan:\n" . ($request->catatan ?? '-'),
            'price' => null, // Akan ditentukan admin
            'status' => 'terkonfirmasi', // Langsung terkonfirmasi untuk offline
            'delivery_option' => 'ambil_toko', // Default untuk offline
        ]);

        // Buat OrderGroup untuk pesanan offline ini dengan status terkonfirmasi
        $group = \App\Models\OrderGroup::create([
            'user_id' => Auth::id(),
            'status' => 'terkonfirmasi',
            'payment_method' => 'offline',
            'delivery_option' => 'ambil_toko',
            'ongkir' => 0,
            'pickup_date' => $waktuKunjungan,
        ]);

        // Hubungkan order dengan group
        $order->update(['order_group_id' => $group->id]);

        return redirect()
            ->route('cart.orders')
            ->with('success', 'Pesanan custom offline berhasil dikirim! Admin akan segera menghubungi Anda untuk konsultasi dan penentuan harga.');
    }

    /**
     * Upload temporary untuk foto offline custom (tidak digunakan lagi)
     */
    public function uploadTemp(Request $request)
    {
        try {
            $request->validate([
                'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            ]);

            if ($request->hasFile('foto')) {
                // Simpan ke storage/app/public/offline-designs
                $path = $request->file('foto')->store('offline-designs', 'public');
                
                // Return URL yang bisa diakses
                $url = Storage::url($path);
                $fullUrl = url($url);

                return response()->json([
                    'success' => true,
                    'path' => $path,
                    'url' => $fullUrl
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Tidak ada file yang diupload'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

}
