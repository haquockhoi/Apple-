<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountProvince extends Model
{
    protected $fillable = ['code', 'name', 'codename', 'division_type'];
}
