<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = ['order_code', 'name', 'email', 'message', 'admin_reply', 'status'];
}
