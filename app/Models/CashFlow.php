<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashFlow extends Model
{
    protected $fillable = [
        'code',
        'fund_type',
        'direction',
        'category_id',
        'category_name',
        'party_type',
        'party_id',
        'party_name',
        'party_phone',
        'amount',
        'occurred_at',
        'user_id',
        'employee_id',
        'status',
        'accounting',
        'debt_status',
        'note',
        'source_type',
        'source_id',
        'meta',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'occurred_at' => 'datetime',
        'accounting' => 'boolean',
        'meta' => 'array',
    ];
}
