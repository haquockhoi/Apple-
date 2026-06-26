<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'order_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'user_id',
        'return_date',
        'total_amount',
        'return_fee',
        'refund_amount',
        'note',
    ];

    public function items()
    {
        return $this->hasMany(OrderReturnItem::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
