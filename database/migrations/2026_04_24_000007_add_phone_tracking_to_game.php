<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add phone number to vouchers to bind them
        Schema::table('vouchers', function (Blueprint $row) {
            if (!Schema::hasColumn('vouchers', 'phone_number')) {
                $row->string('phone_number')->nullable()->after('code');
            }
        });

        // Update game_spins to track by phone and date
        Schema::table('game_spins', function (Blueprint $row) {
            if (!Schema::hasColumn('game_spins', 'phone_number')) {
                $row->string('phone_number')->nullable()->after('session_id');
            }
            if (!Schema::hasColumn('game_spins', 'last_spin_date')) {
                $row->date('last_spin_date')->nullable()->after('spin_count');
            }
        });
    }

    public function down()
    {
        Schema::table('vouchers', function (Blueprint $row) {
            $row->dropColumn('phone_number');
        });
        Schema::table('game_spins', function (Blueprint $row) {
            $row->dropColumn(['phone_number', 'last_spin_date']);
        });
    }
};
