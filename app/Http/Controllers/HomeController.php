<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (Home)
     */
    public function index()
    {
        // Ambil 3 produk terbaru untuk ditampilkan di section "Koleksi Eksklusif"
        $products = Product::latest()->take(3)->get();

        // Kirim data produk ke view home.blade.php
        return view('home', compact('products'));
    }
}
