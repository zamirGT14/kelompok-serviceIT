<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'customer_id',
        'technician_id',
        'service_category_id',
        'service_id',
        'service_ids',
        'status',
        'device_type',
        'device_brand',
        'device_model',
        'problem_description',
        'location_type',
        'district',
        'village',
        'service_address',
        'scheduled_date',
        'scheduled_time',
        'actual_start_at',
        'actual_end_at',
        'diagnosis',
        'diagnosis_fee',
        'solution_applied',
        'parts_cost',
        'service_cost',
        'total_cost',
        'payment_status',
        'admin_notes',
        'cancelled_reason',
        'cancellation_payment_type',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'actual_start_at' => 'datetime',
        'actual_end_at' => 'datetime',
        'parts_cost' => 'float',
        'service_cost' => 'float',
        'total_cost' => 'float',
        'diagnosis_fee' => 'float',
        'service_ids' => 'array',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function photos()
    {
        return $this->hasMany(BookingPhoto::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(BookingStatusLog::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function remoteSessions()
    {
        return $this->hasMany(RemoteSupportSession::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /**
     * Helper to get a string of all selected service names.
     */
    public function getServicesListAttribute()
    {
        if (!empty($this->service_ids)) {
            $services = Service::whereIn('id', $this->service_ids)->pluck('name')->toArray();
            return implode(', ', $services);
        }

        if ($this->service) {
            return $this->service->name;
        }

        return 'General / Diagnosa Umum';
    }
}
