<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

// 🧭 Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SalesReportController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi', [ProductController::class, 'index'])->name('koleksi.index');
Route::view('/tentang', 'about')->name('tentang');
Route::view('/kontak', 'contact')->name('kontak');

// Upload temporary untuk offline custom
Route::post('/upload-temp', [ProductController::class, 'uploadTemp'])->name('upload.temp');


// User area
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [UserController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::post('/profil/update', [UserController::class, 'update'])->name('profile.update');

    Route::post('/koleksi/order', [ProductController::class, 'storeOrder'])->name('koleksi.order');
    Route::post('/koleksi/order-offline', [ProductController::class, 'storeOfflineOrder'])->name('koleksi.order.offline');

     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
     Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::patch('/cart/{order}/payment', [CartController::class, 'updatePayment'])->name('cart.updatePayment');
    Route::post('/alamat', [CartController::class, 'store'])->name('alamat.store');

    Route::get('/pesanan', [App\Http\Controllers\CartController::class, 'orders'])
    ->name('cart.orders');
    Route::post('/pesanan/received/{group}', [App\Http\Controllers\CartController::class, 'confirmReceived'])
    ->name('cart.orders.confirmReceived');
    Route::post('/pesanan/{group}/upload-payment', [CartController::class, 'uploadPaymentProof'])
    ->name('cart.uploadPaymentProof');
    Route::get('/pesanan/invoice/{id}', [CartController::class, 'showInvoice'])->name('cart.invoice');
    Route::get('/pesanan/invoice/{id}/download', [CartController::class, 'downloadInvoice'])->name('cart.invoice.download');
    Route::get('/pesanan/history', [App\Http\Controllers\CartController::class, 'orderHistory'])
    ->name('cart.history');
    Route::post('/pesanan/{id}/reupload-payment', 
    [CartController::class, 'reuploadPayment'])
    ->name('cart.reuploadPayment');

});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.') // 🟢 gunakan `name()` bukan `as()` (lebih stabil di Laravel 11)
    ->group(function () {
        // 🏠 Dashboard
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // 📦 Pesanan
        Route::prefix('orders')->group(function () {
    Route::get('/payments', [AdminOrderController::class, 'payments'])->name('orders.payments');
    Route::get('/details', [AdminOrderController::class, 'details'])->name('orders.details');

    Route::post('/{orderGroup}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/{orderGroup}/update-ongkir', [AdminOrderController::class, 'updateOngkir'])->name('orders.updateOngkir');
    Route::post('/{orderGroup}/update-pengambilan', [AdminOrderController::class, 'updatePickupDate'])->name('orders.updatePickupDate');
    Route::post('/{orderGroup}/update-tanggal-jadi', [AdminOrderController::class, 'updateTanggalJadi'])->name('orders.updateTanggalJadi');
    Route::post('/{orderGroup}/mark-ready', [AdminOrderController::class, 'markAsReady'])->name('orders.markAsReady');
Route::post('/{orderGroup}/mark-sent', 
    [AdminOrderController::class, 'markAsSent'])
    ->name('orders.markAsSent');

Route::post('/{orderGroup}/mark-picked', 
    [AdminOrderController::class, 'markAsPicked'])
    ->name('orders.markAsPicked');

Route::post('/orders/{order}/tracking-number', 
    [AdminOrderController::class, 'updateTrackingNumber'])
    ->name('orders.updateTrackingNumber');


    // 👇 Halaman riwayat pesanan (status: selesai)
    Route::get('/orders/history', [AdminOrderController::class, 'history'])->name('orders.history');
    Route::post('/orders/{order}/update-price', [AdminOrderController::class, 'updateCustomPrice'])->name('orders.updateCustomPrice');


});

        // 👗 Produk
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        // 👥 Pengguna
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');

         Route::get('/sales-report', [SalesReportController::class, 'index'])->name('sales.report');
    });

require __DIR__.'/auth.php';
