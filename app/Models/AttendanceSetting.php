<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'zalo_enabled', 'zalo_allow_attendance', 'zalo_allow_salary',
        'fingerprint_enabled', 'auto_enabled',
    ];

    protected $casts = [
        'zalo_enabled' => 'boolean',
        'zalo_allow_attendance' => 'boolean',
        'zalo_allow_salary' => 'boolean',
        'fingerprint_enabled' => 'boolean',
        'auto_enabled' => 'boolean',
    ];
}