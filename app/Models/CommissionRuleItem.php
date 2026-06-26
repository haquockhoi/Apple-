<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionRuleItem extends Model
{
    protected $fillable = [
        'commission_rule_id',
        'product_id',
        'employee_id',
        'commission_percent',
        'commission_amount',
    ];

    protected $casts = [
        'commission_percent' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function rule()
    {
        return $this->belongsTo(CommissionRule::class, 'commission_rule_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
