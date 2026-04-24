<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSpin extends Model
{
    protected $fillable = ['session_id', 'phone_number', 'spin_count', 'last_spin_date'];

    protected $casts = [
        'last_spin_date' => 'date'
    ];
}
