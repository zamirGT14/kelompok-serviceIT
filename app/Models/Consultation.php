<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_number',
        'customer_id',
        'assigned_technician_id',
        'title',
        'description',
        'device_category',
        'priority',
        'status',
        'converted_to_booking_id',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function convertedBooking()
    {
        return $this->belongsTo(Booking::class, 'converted_to_booking_id');
    }

    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class);
    }
}
