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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_code')->unique(); // Contoh: ORD-1001
        $table->string('customer_name');
        $table->string('whatsapp')->nullable();
        $table->text('address')->nullable();
        $table->date('event_date'); // Tanggal Acara
        $table->time('event_time'); // Jam Makan
        $table->string('service_type'); // Prasmanan / Box
        $table->string('payment_method'); // BCA / Tunai
        $table->string('payment_status'); // Unpaid / DP / Paid
        
        // STATUS PESANAN (Ini yang mau kita edit nanti)
        $table->string('order_status')->default('Pending'); // Pending, Cooking, Delivery, Completed
        
        $table->decimal('total_price', 15, 2);
        $table->text('notes')->nullable();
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
