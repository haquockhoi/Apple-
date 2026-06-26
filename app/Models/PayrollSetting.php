<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PayrollSetting extends Model
{
    protected $guarded = [];
    protected $casts = ['auto_create' => 'boolean', 'auto_update' => 'boolean'];
}