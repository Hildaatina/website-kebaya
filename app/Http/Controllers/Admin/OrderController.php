<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderGroup;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Halaman pesanan menunggu harga & pembayaran
     */
    public function payments()
    {
        // Pesanan menunggu harga (baru submit, belum ada harga final)
        $pendingPriceGroups = OrderGroup::where('status', 'menunggu harga')
            ->with(['user', 'orders.product', 'alamat'])
            ->latest()
            ->get();

        // Pesanan siap bayar (sudah ada harga, menunggu bukti bayar)
        $readyToPayGroups = OrderGroup::where('status', 'siap bayar')
            ->with(['user', 'orders.product', 'alamat'])
            ->latest()
            ->get();

        // Pesanan menunggu konfirmasi pembayaran
        $waitingConfirmationGroups = OrderGroup::where('status', 'menunggu konfirmasi')
            ->with(['user', 'orders.product', 'alamat'])
            ->latest()
            ->get();

        return view('admin.orders.payments', compact('pendingPriceGroups', 'readyToPayGroups', 'waitingConfirmationGroups'));
    }

    /**
     * Halaman daftar pesanan aktif (terkonfirmasi & dikirim)
     */
    public function details()
    {
        // Order Groups yang sudah dikonfirmasi
        $groups = OrderGroup::whereIn('status', [
                'terkonfirmasi',
                'dikirim'
            ])
            ->with(['orders.product', 'user', 'alamat'])
            ->latest()
            ->get();

        return view('admin.orders.details', compact('groups'));
    }

    /**
     * Update harga custom & cek apakah semua order dalam group sudah ada harga
     */
    public function updateCustomPrice(Request $request, $orderId)
    {
        $request->validate([
            'price' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($orderId);
        $order->update(['price' => $request->price]);

        // Cek apakah order ini ada dalam group
        if ($order->order_group_id) {
            $group = OrderGroup::find($order->order_group_id);
            
            // Reload group untuk mendapatkan data terbaru
            $group->refresh();
            
            // Cek apakah semua order dalam group sudah ada harga
            $allHavePrice = $group->orders->every(function($o) {
                return $o->price !== null && $o->price >= 0;
            });

            // Jika ambil toko: langsung siap bayar (ongkir sudah 0)
            // Jika ekspedisi: tunggu ongkir diset dulu
            if ($allHavePrice && $group->status === 'menunggu harga') {
                if ($group->delivery_option === 'ambil_toko') {
                    // Ambil toko: langsung siap bayar
                    $group->update(['status' => 'siap bayar']);
                } elseif ($group->ongkir !== null) {
                    // Ekspedisi: cek ongkir sudah diset
                    $group->update(['status' => 'siap bayar']);
                }
            }
        }

        return back()->with('success', 'Harga custom berhasil diperbarui!');
    }

    /**
     * Admin konfirmasi / tolak pembayaran
     */
    public function updateStatus(Request $request, $id)
{
    $request->validate(['status' => 'required|string']);

    $group = OrderGroup::findOrFail($id);
    $status = $request->status;

    // Update status group
    $group->update(['status' => $status]);

    // Jika terkonfirmasi: set semua order di group -> terkonfirmasi
    if ($status === 'terkonfirmasi') {
        $group->orders()->update(['status' => 'terkonfirmasi']);
    }

    // Jika ditolak: set semua order di group -> ditolak
    if ($status === 'ditolak') {
        $group->orders()->update(['status' => 'ditolak']);
    }

    return back()->with('success', 'Status pembayaran berhasil diperbarui!');
}


    /**
     * Update ongkos kirim & cek apakah sudah siap bayar
     * (Hanya untuk ekspedisi, ambil toko otomatis 0)
     */
    public function updateOngkir(Request $request, OrderGroup $orderGroup)
    {
        $request->validate([
            'ongkir' => 'required|numeric|min:0',
        ]);

        $orderGroup->update(['ongkir' => $request->ongkir]);

        // Cek apakah semua order sudah ada harga
        $allHavePrice = $orderGroup->orders->every(function($o) {
            return $o->price !== null && $o->price >= 0;
        });

        // Reload untuk mendapatkan ongkir terbaru
        $orderGroup->refresh();

        // Jika semua sudah ada harga dan ongkir sudah diset, ubah status jadi 'siap bayar'
        if ($allHavePrice && $orderGroup->ongkir !== null && $orderGroup->status === 'menunggu harga') {
            $orderGroup->update(['status' => 'siap bayar']);
            $orderGroup->orders()->update(['status' => 'siap bayar']);
        }

        return back()->with('success', 'Ongkir berhasil diperbarui!');
    }

    /**
     * Update tanggal pengambilan / pengiriman
     */
    public function updatePickupDate(Request $request, OrderGroup $orderGroup)
    {
        $request->validate([
            'pickup_date' => 'required|date',
        ]);

        $orderGroup->update(['pickup_date' => $request->pickup_date]);

        return back()->with('success', 'Tanggal berhasil diperbarui!');
    }

    /**
     * Update tanggal jadi (tanggal produksi selesai)
     */
    public function updateTanggalJadi(Request $request, OrderGroup $orderGroup)
    {
        $request->validate([
            'tanggal_jadi' => 'required|date',
        ]);

        $orderGroup->update(['tanggal_jadi' => $request->tanggal_jadi]);

        return back()->with('success', 'Tanggal jadi berhasil diperbarui!');
    }

    /**
     * Manual: Tandai pesanan siap bayar
     */
    public function markAsReady(OrderGroup $orderGroup)
    {
        // Validasi: semua order harus ada harga
        $allHavePrice = $orderGroup->orders->every(function($o) {
            return $o->price !== null && $o->price >= 0;
        });

        if (!$allHavePrice) {
            return back()->with('error', 'Tidak bisa ditandai siap bayar! Masih ada produk yang belum ada harga.');
        }

        // Validasi: jika ekspedisi, ongkir harus sudah diset
        if ($orderGroup->delivery_option === 'ekspedisi' && $orderGroup->ongkir === null) {
            return back()->with('error', 'Tidak bisa ditandai siap bayar! Ongkir ekspedisi belum diset.');
        }

        // Update status
        $orderGroup->update(['status' => 'siap bayar']);
        $orderGroup->orders()->update(['status' => 'siap bayar']);

        return back()->with('success', 'Pesanan berhasil ditandai siap bayar! Customer sekarang bisa melakukan pembayaran.');
    }

    /**
     * 🟠 ADMIN → TANDAI SUDAH DIKIRIM (EKSPEDISI)
     */
    public function markAsSent($orderGroup)
    {
        $group = OrderGroup::findOrFail($orderGroup);

        if ($group->delivery_option !== 'ekspedisi') {
            return back()->with('error', 'Pesanan ini bukan ekspedisi.');
        }

        if ($group->status !== 'terkonfirmasi') {
            return back()->with('error', 'Pesanan belum siap dikirim.');
        }

        $group->update([
            'status' => 'dikirim',
            'shipped_at' => now(), // Catat tanggal pengiriman
        ]);

        return back()->with('success', 'Pesanan berhasil ditandai sebagai dikirim pada ' . now()->translatedFormat('d F Y, H:i'));
    }

    /**
     * 🔵 ADMIN → TANDAI SUDAH DIAMBIL (AMBIL TOKO)
     */
    public function markAsPicked($orderGroup)
    {
        $group = OrderGroup::findOrFail($orderGroup);

        if ($group->delivery_option !== 'ambil_toko') {
            return back()->with('error', 'Pesanan ini bukan ambil di toko.');
        }

        if ($group->status !== 'terkonfirmasi') {
            return back()->with('error', 'Pesanan belum siap diambil.');
        }

        // Validasi: Untuk pesanan NON-OFFLINE, tanggal pengambilan wajib diisi
        if ($group->payment_method !== 'offline' && !$group->pickup_date) {
            return back()->with('error', 'Tanggal pengambilan belum diisi! Silakan isi tanggal pengambilan terlebih dahulu.');
        }

        $group->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan berhasil ditandai sebagai sudah diambil.');
    }

    /**
     * Riwayat pesanan selesai
     */
    public function history()
    {
        $groups = OrderGroup::where('status', 'selesai')
            ->with(['orders.product', 'user'])
            ->latest()
            ->get();

        return view('admin.orders.history', compact('groups'));
    }

    /**
     * Lihat bukti pembayaran
     */
    public function show(Order $order)
    {
        $order->load(['user', 'product']);
        return view('admin.orders.show', compact('order'));
    }

    /**
 * Admin mengisi Nomor Resi
 */
public function updateTrackingNumber(Request $request, Order $order)
{
    $request->validate([
        'tracking_number' => 'required|string|max:255'
    ]);

    $order->update([
        'tracking_number' => $request->tracking_number
    ]);

    return back()->with('success', 'Nomor resi berhasil diperbarui!');
}


}
