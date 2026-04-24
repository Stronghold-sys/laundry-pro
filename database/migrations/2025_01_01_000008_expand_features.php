<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Banner Promosi
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image');
            $table->string('link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabel Testimoni
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('comment');
            $table->integer('stars')->default(5);
            $table->boolean('is_displayed')->default(true);
            $table->timestamps();
        });

        // Tabel Komplain & Feedback
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->nullable();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->text('admin_reply')->nullable();
            $table->enum('status', ['pending', 'resolved'])->default('pending');
            $table->timestamps();
        });

        // Update Tabel Orders untuk Pickup/Delivery
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('order_type', ['pickup_delivery', 'drop_off'])->default('drop_off');
            $table->dateTime('pickup_time')->nullable();
            $table->dateTime('delivery_time')->nullable();
            $table->decimal('delivery_fee', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('feedbacks');
    }
};
