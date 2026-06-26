<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SalaryTemplate extends Model
{
    protected $guarded = [];
   protected $casts = ['has_bonus' => 'boolean', 'has_commission' => 'boolean', 'has_allowance' => 'boolean', 'has_deduction' => 'boolean', 'config' => 'array'];
}