<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_number',
        'payable_type',
        'payable_id',
        'customer_id',
        'amount',
        'payment_method',
        'status',
        'proof_path',
        'bank_name',
        'sender_name',
        'transaction_ref',
        'confirmed_by',
        'confirmed_at',
        'reject_reason',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'float',
        'confirmed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function payable()
    {
        return $this->morphTo();
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
