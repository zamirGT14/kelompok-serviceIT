<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemoteSupportSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_code',
        'customer_id',
        'technician_id',
        'booking_id',
        'status',
        'issue_description',
        'resolution_notes',
        'started_at',
        'ended_at',
        'duration_minutes',
        'cost',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
        'cost' => 'float',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
