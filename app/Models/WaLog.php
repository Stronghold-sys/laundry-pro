<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaLog extends Model
{
    public $timestamps = true;
    protected $fillable = ['order_id', 'phone', 'message', 'status', 'error_message', 'sent_at'];
}
