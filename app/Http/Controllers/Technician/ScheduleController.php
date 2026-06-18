<?php
namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\TechnicianSchedule;
use App\Models\Booking;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $techId = auth()->id();
        
        $schedules = TechnicianSchedule::where('technician_id', $techId)
            ->where('date', '>=', today())
            ->orderBy('date', 'asc')
            ->get();

        $assignedBookings = Booking::where('technician_id', $techId)
            ->where('scheduled_date', '>=', today())
            ->with('customer', 'category')
            ->get();

        return view('technician.schedule.index', compact('schedules', 'assignedBookings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'is_available' => 'required|boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        TechnicianSchedule::updateOrCreate(
            [
                'technician_id' => auth()->id(),
                'date' => $request->date,
            ],
            [
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'is_available' => $request->is_available,
                'notes' => $request->notes,
            ]
        );

        return back()->with('success', 'Jadwal ketersediaan berhasil diperbarui.');
    }
}
