<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Label alamat: misalnya "Alamat Utama", "Kantor", "Orang Tua"
            $table->string('label')->default('Alamat Utama');

            // Nama penerima barang (kadang beda dengan akun user)
            $table->string('recipient_name')->nullable();

            // Nomor telepon penerima
            $table->string('phone')->nullable();

            // Detail alamat lengkap
            $table->text('detail');

            // Provinsi, kota, kecamatan opsional
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('postal_code')->nullable();

            // Apakah ini alamat utama?
            $table->boolean('is_primary')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
