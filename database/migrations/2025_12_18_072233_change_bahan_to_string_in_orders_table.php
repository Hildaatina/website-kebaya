<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Ubah kolom bahan dari ENUM ke STRING
            $table->string('bahan', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kembalikan ke ENUM jika rollback
            $table->enum('bahan', ['Satin Velvet', 'Hero', 'Rayon', 'Sifon', 'Maxmara'])->nullable()->change();
        });
    }
};
