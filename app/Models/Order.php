<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'receiver_name',
        'receiver_phone',
        'receiver_address',
        'receiver_city_id',
        'receiver_ward_id',
        'order_date',
        'total_amount',
        'discount_amount',
        'customer_need_pay',
        'delivery_time',
        'note',
        'sale_type',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function receiverCity()
    {
        return $this->belongsTo(City::class, 'receiver_city_id');
    }

    public function receiverWard()
    {
        return $this->belongsTo(Ward::class, 'receiver_ward_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}