<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    /**
     * Halaman daftar pesanan admin
     */
    public function details()
    {
        $groups = OrderGroup::whereIn('status', [
                'menunggu konfirmasi',
                'terkonfirmasi',
                'dikirim',
            ])
            ->with(['user', 'orders.product', 'alamat'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.details', compact('groups'));
    }

    /**
     * Update ongkos kirim
     */
    public function updateOngkir(Request $request, $groupId)
    {
        $request->validate([
            'ongkir' => 'required|numeric|min:0',
        ]);

        $group = OrderGroup::findOrFail($groupId);
        $group->update(['ongkir' => $request->ongkir]);

        return back()->with('success', 'Ongkir berhasil diperbarui!');
    }

    /**
     * Update tanggal pengambilan / pengiriman
     */
    public function updatePickupDate(Request $request, $groupId)
    {
        $request->validate([
            'pickup_date' => 'required|date',
        ]);

        $group = OrderGroup::findOrFail($groupId);
        $group->update(['pickup_date' => $request->pickup_date]);

        return back()->with('success', 'Tanggal berhasil diperbarui!');
    }

    /**
     * Update tanggal jadi (tanggal produksi selesai)
     */
    public function updateTanggalJadi(Request $request, $groupId)
    {
        $request->validate([
            'tanggal_jadi' => 'required|date',
        ]);

        $group = OrderGroup::findOrFail($groupId);
        $group->update(['tanggal_jadi' => $request->tanggal_jadi]);

        return back()->with('success', 'Tanggal jadi berhasil diperbarui!');
    }

    /**
     * ADMIN – PESANAN DIKIRIM (ekspedisi)
     * Status → 'dikirim'
     */
    public function markAsSent($groupId)
    {
        $group = OrderGroup::findOrFail($groupId);

        if ($group->delivery_option !== 'ekspedisi') {
            return back()->with('error', 'Pesanan ini bukan ekspedisi.');
        }

        $group->update(['status' => 'dikirim']);

        return back()->with('success', 'Pesanan berhasil ditandai sebagai sudah dikirim.');
    }

    /**
     * ADMIN – PESANAN DIAMBIL (ambil di toko)
     * Status → 'selesai'
     */
    public function markAsPicked($groupId)
    {
        $group = OrderGroup::findOrFail($groupId);

        if ($group->delivery_option !== 'ambil_toko') {
            return back()->with('error', 'Pesanan ini bukan ambil di toko.');
        }

        $group->update(['status' => 'selesai']);

        return back()->with('success', 'Pesanan berhasil ditandai sebagai sudah diambil.');
    }
}
