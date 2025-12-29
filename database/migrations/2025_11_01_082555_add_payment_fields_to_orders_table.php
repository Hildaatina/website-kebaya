<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        if (!Schema::hasColumn('orders', 'alamat')) {
            $table->string('alamat')->nullable();
        }
        if (!Schema::hasColumn('orders', 'payment_proof')) {
            $table->string('payment_proof')->nullable();
        }
        if (!Schema::hasColumn('orders', 'status')) {
            $table->string('status')->default('belum dibayar');
        }
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['alamat', 'payment_proof', 'status']);
    });
}

};
