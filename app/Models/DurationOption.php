<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DurationOption extends Model
{
    protected $fillable = ['name', 'label', 'multiplier_price', 'estimated_hours', 'is_active'];
}
