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
        Schema::table('order_groups', function (Blueprint $table) {
            // Tambahkan kolom tanggal_jadi (tanggal produksi selesai)
            if (!Schema::hasColumn('order_groups', 'tanggal_jadi')) {
                $table->date('tanggal_jadi')->nullable()->after('pickup_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_groups', function (Blueprint $table) {
            if (Schema::hasColumn('order_groups', 'tanggal_jadi')) {
                $table->dropColumn('tanggal_jadi');
            }
        });
    }
};
