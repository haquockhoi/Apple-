<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_code',
        'name',
        'fullname',
        'phone',
        'phone_2',
        'email',
        'birthday',
        'gender',
        'facebook',
        'address',
        'province',
        'ward',
        'customer_group',
        'note',
        'customer_type',
        'invoice_buyer_name',
        'invoice_tax_code',
        'invoice_address',
        'invoice_province',
        'invoice_ward',
        'invoice_identity_number',
        'invoice_passport',
        'invoice_email',
        'invoice_phone',
        'invoice_bank_name',
        'invoice_bank_account',
        'avatar',
        'status',
        'created_by',
    ];

    protected $casts = [
        'status' => 'boolean',
        'birthday' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
