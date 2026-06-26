<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'supplier_code',
        'name',
        'phone',
        'email',
        'address',
        'province',
        'ward',
        'supplier_group',
        'note',
        'city_id',
        'ward_id',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function wardRelation()
    {
        return $this->belongsTo(Ward::class, 'ward_id');
    }
}