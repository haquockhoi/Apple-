<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySheet extends Model
{
    protected $fillable = [
        'code', 'name', 'pay_cycle', 'work_from', 'work_to', 'scope', 'status',
        'total_salary', 'paid_amount', 'created_by', 'locked_by', 'locked_at',
        'cancelled_at', 'note',
    ];

    protected $casts = [
        'work_from' => 'date',
        'work_to' => 'date',
        'locked_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'total_salary' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(SalarySheetItem::class);
    }
}
