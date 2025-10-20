<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->unique();
            $table->json('items'); // detail barang
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('payment_method')->nullable(); // Bank BCA / COD
            $table->string('courier')->nullable(); // JNE / J&T / POS
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->text('address')->nullable();
            $table->string('payment_status')->default('Menunggu Pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
