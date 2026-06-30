<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountLoginSession extends Model
{
    protected $primaryKey = 'session_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['session_id', 'user_id', 'confirmed_at'];

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime'];
    }
}
