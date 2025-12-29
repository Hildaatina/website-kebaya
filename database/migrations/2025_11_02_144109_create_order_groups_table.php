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
    Schema::create('order_groups', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('status')->default('menunggu konfirmasi');
        $table->string('payment_method')->nullable();
        $table->string('payment_proof')->nullable();
        $table->integer('ongkir')->nullable();
        $table->date('pickup_date')->nullable();
        $table->string('delivery_option')->nullable();
        $table->foreignId('alamat_id')->nullable()->constrained('addresses')->nullOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_groups');
    }
};
