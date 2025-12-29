<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        // ============================
        // 🔹 FILTER TANGGAL
        // ============================
        $startDate = $request->start_date;
        $endDate   = $request->end_date;

        $orderQuery = Order::with(['product', 'user'])
            ->where('status', 'terkonfirmasi'); // hanya pesanan valid

        if ($startDate && $endDate) {
            $orderQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        $orders = $orderQuery->get();

        // ============================
        // 🔹 STATISTIK RINGKAS
        // ============================
        $totalOrders    = $orders->count();
        $totalRevenue   = $orders->sum(fn($o) => $o->price ?? ($o->product->price ?? 0));
        $totalProducts  = Product::count();


        // ============================
        // 🔹 STATISTIK PER PRODUK
        // ============================
        $productStats = Product::with(['orders' => function ($q) use ($startDate, $endDate) {
    if ($startDate && $endDate) {
        $q->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
    }
}])->get()
    ->map(function ($product) {
        $totalSold = $product->orders->count();

        $totalRevenue = $product->orders->sum(function ($order) use ($product) {
            return $order->price     // Jika custom price ada → pakai ini
                ?? $product->price  // Jika tidak → pakai harga produk asli
                ?? 0;
        });

        $product->total_sold = $totalSold;
        $product->total_revenue = $totalRevenue;
        return $product;
    });


        return view('admin.sales-report', compact(
            'orders',
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'productStats',
            'startDate',
            'endDate'
        ));
    }
}
