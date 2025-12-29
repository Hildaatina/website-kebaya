<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')->constrained()->onDelete('cascade');

        // Custom upload & pilihan
        $table->string('custom_image')->nullable();
        $table->string('warna')->nullable();
        $table->enum('bahan', ['Satin Velvet', 'Hero', 'Rayon', 'Sifon', 'Maxmara'])->nullable();

        // Ukuran tubuh
        $table->decimal('lebar_punggung', 5, 2);
        $table->decimal('keliling_badan', 5, 2);
        $table->decimal('panjang_pinggang', 5, 2);
        $table->decimal('keliling_pinggang', 5, 2);
        $table->decimal('keliling_pinggul', 5, 2);
        $table->decimal('panjang_baju', 5, 2);
        $table->decimal('panjang_tangan', 5, 2);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
