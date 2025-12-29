<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function index()
{
    $totalProducts = Product::count();
    $totalOrders   = Order::count();
    $totalUsers    = User::count();

    // Pendapatan TOTAL
    $totalRevenue = Order::with('product')
        ->whereRaw('LOWER(status) = "terkonfirmasi"')
        ->get()
        ->sum(function ($order) {
            return $order->price ?? ($order->product->price ?? 0);
        });

    $orders = Order::with(['user', 'product'])
        ->latest()
        ->take(5)
        ->get();

    return view('admin.dashboard', compact(
        'totalProducts',
        'totalOrders',
        'totalUsers',
        'totalRevenue',
        'orders'
    ));
}

}
