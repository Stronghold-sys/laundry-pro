<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duration_options', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Reguler, Express, etc.
            $table->string('label'); // 3-4 Hari, 8 Jam, etc.
            $table->decimal('multiplier_price', 5, 2)->default(1.00);
            $table->integer('estimated_hours')->default(72);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duration_options');
    }
};
