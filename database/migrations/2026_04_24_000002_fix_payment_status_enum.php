<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix the payment_status enum to include 'waiting_verification'
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `payment_status` ENUM('unpaid', 'paid', 'waiting_verification') DEFAULT 'unpaid'");
        
        // Add profile_photo column to users table
        if (!Schema::hasColumn('users', 'profile_photo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('profile_photo')->nullable()->after('role');
            });
        }
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `payment_status` ENUM('unpaid', 'paid') DEFAULT 'unpaid'");
        
        if (Schema::hasColumn('users', 'profile_photo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('profile_photo');
            });
        }
    }
};
