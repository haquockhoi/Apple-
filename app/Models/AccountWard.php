<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountWard extends Model
{
    protected $fillable = ['code', 'province_code', 'name', 'codename', 'division_type'];
}
