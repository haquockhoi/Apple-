<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPeriod extends Model
{
    protected $fillable = ['name', 'start_day', 'pay_cycle', 'period_start', 'period_end', 'status'];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
    ];
}