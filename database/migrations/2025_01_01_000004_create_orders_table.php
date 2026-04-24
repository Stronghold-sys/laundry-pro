<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique(); // Resi
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address')->nullable();
            
            $table->foreignId('service_id')->constrained();
            $table->decimal('weight_kg', 8, 2);
            $table->string('duration_option'); // Nama durasi saat order
            $table->text('notes')->nullable();
            
            $table->string('voucher_code')->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total_price', 12, 2);
            
            $table->string('payment_method');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('status', [
                'pending', 'queued', 'washing', 'drying', 'ironing', 'packaging', 'ready', 'delivered'
            ])->default('pending');
            
            $table->string('payment_proof')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
