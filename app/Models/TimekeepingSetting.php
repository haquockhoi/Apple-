<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimekeepingSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'half_day_enabled' => 'boolean',
        'half_day_record_late' => 'boolean',
        'late_enabled' => 'boolean',
        'early_enabled' => 'boolean',
        'ot_before_enabled' => 'boolean',
        'ot_after_enabled' => 'boolean',
        'single_inout_enabled' => 'boolean',
        'auto_checkin' => 'boolean',
        'checkin_no_schedule' => 'boolean',
    ];
}
