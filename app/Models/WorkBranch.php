<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WorkBranch extends Model
{
    protected $guarded = [];
    protected $casts = ['working_days' => 'array', 'is_active' => 'boolean'];
}