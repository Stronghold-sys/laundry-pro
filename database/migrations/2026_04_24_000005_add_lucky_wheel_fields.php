<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->boolean('is_personal')->default(false)->after('is_active');
            $table->timestamp('expires_at')->nullable()->after('end_date');
        });

        Schema::create('game_spins', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->integer('spin_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn(['is_personal', 'expires_at']);
        });
        Schema::dropIfExists('game_spins');
    }
};
