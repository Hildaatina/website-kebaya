<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Address;
use App\Models\OrderGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang pesanan user
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->where('status', 'belum dibayar')
            ->with('product')
            ->latest()
            ->get();

        $addresses = Address::where('user_id', Auth::id())->get();
        $defaultAddress = $addresses->where('is_primary', true)->first();

        return view('cart.index', compact('orders', 'addresses', 'defaultAddress'));
    }

    /**
     * Simpan alamat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'detail' => 'required|string|max:255',
        ]);

        Address::create([
            'user_id' => Auth::id(),
            'label' => 'Alamat Baru',
            'detail' => $request->detail,
            'is_primary' => false,
        ]);

        return back()->with('success', 'Alamat baru berhasil ditambahkan!');
    }

    /**
     * 🔥 CHECKOUT — Submit pesanan ke admin (tanpa validasi harga)
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'orders' => 'required|array|min:1',
            'alamat_id' => 'nullable|exists:addresses,id',
            'new_alamat' => 'nullable|string',
            'delivery_option' => 'required|string|in:ambil_toko,ekspedisi',
        ]);

        $user = Auth::user();

        /**
         * 🔹 Tentukan alamat
         * Jika user tulis alamat baru → buat
         * Jika pilih alamat lama → pakai
         */
        if ($request->filled('new_alamat')) {
            $address = Address::create([
                'user_id' => $user->id,
                'label' => 'Alamat Baru',
                'detail' => $request->new_alamat,
                'is_primary' => false,
            ]);
            $alamatId = $address->id;
        } else {
            $alamatId = $request->alamat_id;
            $address  = Address::find($alamatId);
        }

        /**
         * 🔹 Cek apakah semua order yang dipilih sudah ada harga
         */
        $ordersToCheckout = Order::whereIn('id', $request->orders)
            ->where('user_id', $user->id)
            ->get();

        $allHavePrice = $ordersToCheckout->every(function($order) {
            return $order->price !== null && $order->price >= 0;
        });

        /**
         * 🔹 Tentukan status awal:
         * - Jika semua sudah ada harga & ambil toko → siap bayar
         * - Jika semua sudah ada harga & ekspedisi → menunggu harga (tunggu ongkir)
         * - Jika ada yang belum ada harga → menunggu harga
         */
        $initialStatus = 'menunggu harga';
        if ($allHavePrice && $request->delivery_option === 'ambil_toko') {
            $initialStatus = 'siap bayar'; // Langsung siap bayar
        }

        /**
         * 🔹 BUAT Order Group
         * Jika ambil toko, ongkir = 0
         */
        $group = OrderGroup::create([
            'user_id'         => $user->id,
            'status'          => $initialStatus,
            'payment_method'  => null, // Belum bayar
            'delivery_option' => $request->delivery_option,
            'payment_proof'   => null,
            'alamat_id'       => $alamatId,
            'ongkir'          => $request->delivery_option === 'ambil_toko' ? 0 : null, // Auto 0 untuk ambil toko
        ]);

        /**
         * 🔹 Update semua order terpilih → masuk group
         */
        Order::whereIn('id', $request->orders)
            ->where('user_id', $user->id)
            ->update([
                'order_group_id' => $group->id,
                'status'         => $initialStatus,
                'delivery_option'=> $request->delivery_option,
                'alamat'         => $address->detail ?? null,
            ]);

        $message = $initialStatus === 'siap bayar' 
            ? 'Pesanan berhasil disubmit! Silakan lakukan pembayaran.' 
            : 'Pesanan berhasil disubmit! Admin akan segera menentukan harga dan ongkir.';

        return redirect()
            ->route('cart.orders')
            ->with('success', $message);
    }

    /**
     * Halaman "Pesanan Saya"
     */
    public function orders()
    {
        $userId = Auth::id();

        $activeStatuses = ['menunggu harga', 'siap bayar', 'menunggu konfirmasi', 'terkonfirmasi', 'dikirim'];

        $orderGroups = OrderGroup::where('user_id', $userId)
            ->whereIn('status', $activeStatuses)
            ->with(['user', 'orders.product', 'alamat'])
            ->latest()
            ->paginate(10);

        return view('cart.orders', compact('orderGroups'));
    }

    /**
     * Upload bukti pembayaran untuk pesanan yang sudah siap bayar
     */
    public function uploadPaymentProof(Request $request, $groupId)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
            'payment_method' => 'required|string|in:transfer_bank,qris,ewallet',
        ]);

        $group = OrderGroup::where('id', $groupId)
            ->where('user_id', Auth::id())
            ->where('status', 'siap bayar')
            ->firstOrFail();

        $path = $request->file('payment_proof')->store('payments', 'public');

        $group->update([
            'payment_proof' => $path,
            'payment_method' => $request->payment_method,
            'status' => 'menunggu konfirmasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload! Menunggu konfirmasi admin.');
    }

    /**
     * Riwayat pesanan selesai / ditolak
     */
    public function orderHistory()
    {
        $groups = OrderGroup::where('user_id', Auth::id())
            ->whereIn('status', ['selesai', 'ditolak'])
            ->with(['orders.product'])
            ->latest()
            ->get();

        return view('cart.history', compact('groups'));
    }

    /**
     * Tampilkan invoice normal
     */
    public function showInvoice($id)
    {
        $group = OrderGroup::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['orders.product', 'user', 'alamat'])
            ->firstOrFail();

        $subtotal = $group->orders->sum(fn($order) =>
            $order->product?->price ?? $order->price ?? 0
        );

        $ongkir = $group->ongkir ?? 0;
        $total  = $subtotal + $ongkir;

        return view('cart.invoice', compact('group', 'subtotal', 'ongkir', 'total'));
    }

    /**
     * Download PDF invoice
     */
    public function downloadInvoice($id)
    {
        $group = OrderGroup::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['orders.product', 'user', 'alamat'])
            ->firstOrFail();

        $subtotal = $group->orders->sum(fn($order) =>
            $order->product?->price ?? $order->price ?? 0
        );

        $ongkir = $group->ongkir ?? 0;
        $total  = $subtotal + $ongkir;

        $pdf = Pdf::loadView(
            'cart.invoice-pdf',
            compact('group', 'subtotal', 'ongkir', 'total')
        )->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $group->id . '.pdf');
    }

    /**
     * User konfirmasi pesanan diterima
     */
    public function confirmReceived($groupId)
    {
        $group = OrderGroup::where('user_id', Auth::id())
            ->findOrFail($groupId);

        if ($group->status === 'dikirim') {
            $group->update(['status' => 'selesai']);
        }

        return back()->with('success', 'Terima kasih! Pesanan telah ditandai sebagai diterima.');
    }

    /**
     * Upload ulang bukti pembayaran jika ditolak
     */
    public function reuploadPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $group = OrderGroup::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $path = $request->file('payment_proof')->store('payments', 'public');

        $group->update([
            'payment_proof' => $path,
            'status' => 'menunggu konfirmasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload ulang!');
    }
}
