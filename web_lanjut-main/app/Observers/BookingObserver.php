<?php

namespace App\Observers;

use App\Models\Booking;

class BookingObserver
{
    /**
     * Handle the Booking "updated" event.
     */
    public function updated(Booking $booking): void
    {
        // 1. Auto-log status transitions
        if ($booking->isDirty('status')) {
            $booking->statusLogs()->create([
                'from_status' => $booking->getOriginal('status'),
                'to_status' => $booking->status,
                'changed_by' => auth()->id() ?? $booking->customer_id,
                'notes' => 'Status transitioned automatically.',
            ]);

            // 2. Update stats: Increment technician's total jobs completed on completion
            if ($booking->status === 'completed' && $booking->technician_id) {
                $profile = $booking->technician->technicianProfile;
                if ($profile) {
                    $profile->increment('total_jobs_done');
                }
            }
        }
    }
}
