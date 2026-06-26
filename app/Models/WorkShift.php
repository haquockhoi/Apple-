<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkShift extends Model
{
    protected $fillable = ['name', 'start_time', 'end_time', 'total_hours', 'is_active', 'checkin_start', 'checkin_end'];

    protected $casts = ['is_active' => 'boolean'];
    public function schedules()
    {
        return $this->hasMany(WorkSchedule::class);
    }
}