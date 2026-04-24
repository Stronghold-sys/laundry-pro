<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'customer_name', 'customer_phone', 'customer_address',
        'service_id', 'weight_kg', 'duration_option', 'notes',
        'voucher_code', 'discount_amount', 'subtotal', 'total_price',
        'payment_method', 'payment_status', 'status', 'payment_proof',
        'order_type', 'pickup_time', 'delivery_time', 'delivery_fee',
        'amount_paid', 'change_amount'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(OrderStatusLog::class);
    }
}
