<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashParty extends Model
{
    protected $fillable = [
        'type',
        'code',
        'name',
        'phone',
        'address',
        'province',
        'ward',
        'note',
    ];
}
