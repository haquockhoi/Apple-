<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
       'user_group_id',
        'avatar',
        'business_type',
        'representative',
        'birthday',
        'gender',
        'id_number',
        'id_issue_date',
        'id_issue_place',
        'shop_name',
        'business_field',
        'branch_count',
        'phone',
        'address',
        'city_id',
        'ward_id',
        // APPLE_ACCOUNT_SECURITY_FIELDS
        'profile_note',
        'account_province_code',
        'account_ward_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'date',
            'two_factor_enabled' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}