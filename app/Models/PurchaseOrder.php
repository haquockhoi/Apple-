<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'supplier_id',
        'received_by',
        'user_id',
        'purchase_date',
        'total_amount',
        'status',
        'note',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

  public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}