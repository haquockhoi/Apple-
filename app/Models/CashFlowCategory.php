<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashFlowCategory extends Model
{
    protected $fillable = [
        'code',
        'name',
        'direction',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
