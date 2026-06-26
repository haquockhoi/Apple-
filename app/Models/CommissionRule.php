<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionRule extends Model
{
    protected $fillable = [
        'name',
        'scope',
        'branch_name',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(CommissionRuleItem::class);
    }
}
