<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'name',
        'fullname',
        'phone',
        'email',
        'gender',
        'birthday',
        'address',
        'position',
        'department',
        'salary',
        'status',
        'avatar',
        'start_date',
        'note',
        'identity_number',
        'province',
        'ward',
        'facebook',
    ];

    protected $casts = [
        'status' => 'boolean',
        'birthday' => 'date',
        'salary' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}