<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Tambahkan kolom delivery_option kalau belum ada
            if (!Schema::hasColumn('orders', 'delivery_option')) {
                $table->enum('delivery_option', ['ambil_toko', 'ekspedisi'])
                      ->default('ekspedisi')
                      ->after('payment_proof');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('delivery_option');
        });
    }
};
