<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value', 'min_order', 
        'max_uses', 'used_count', 'start_date', 'end_date', 'is_active',
        'is_personal', 'is_in_game', 'expires_at', 'phone_number'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'expires_at' => 'datetime',
        'is_personal' => 'boolean',
        'is_in_game' => 'boolean',
        'is_active' => 'boolean',
    ];
}
