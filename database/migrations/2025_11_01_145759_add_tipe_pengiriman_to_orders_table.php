<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'tipe_pengiriman')) {
                $table->enum('tipe_pengiriman', ['ambil_toko', 'ekspedisi'])
                      ->default('ekspedisi')
                      ->after('catatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('tipe_pengiriman');
        });
    }
};
