<?php
namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingStatusLog;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $todayJobs = Booking::where('technician_id', $user->id)
            ->whereDate('scheduled_date', today())
            ->with('customer', 'service', 'category')
            ->get();
        $activeJobs = Booking::where('technician_id', $user->id)
            ->whereIn('status', ['assigned', 'in_progress', 'diagnosing', 'waiting_parts', 'repairing', 'testing'])
            ->count();
        $completedJobs = Booking::where('technician_id', $user->id)->where('status', 'completed')->count();
        $totalJobs = Booking::where('technician_id', $user->id)->count();
        $pendingConsultations = \App\Models\Consultation::where('assigned_technician_id', $user->id)
            ->whereIn('status', ['assigned', 'in_progress'])->count();
        
        return view('technician.dashboard', compact('todayJobs', 'activeJobs', 'completedJobs', 'totalJobs', 'pendingConsultations'));
    }

    public function index()
    {
        $jobs = Booking::where('technician_id', auth()->id())
            ->with('customer', 'service', 'category')
            ->latest('scheduled_date')
            ->paginate(10);
        return view('technician.jobs.index', compact('jobs'));
    }

    public function show($id)
    {
        $job = Booking::where('technician_id', auth()->id())
            ->with('customer', 'service', 'category', 'statusLogs.changer', 'photos')
            ->findOrFail($id);
        return view('technician.jobs.show', compact('job'));
    }

    public function start($id)
    {
        $booking = Booking::where('technician_id', auth()->id())->findOrFail($id);
        $booking->update(['status' => 'in_progress', 'actual_start_at' => now()]);
        return back()->with('success', 'Pekerjaan dimulai!');
    }

    public function diagnose(Request $request, $id)
    {
        $request->validate([
            'diagnosis'     => 'required|string|max:2000',
            'diagnosis_fee' => 'nullable|numeric|min:0',
            'parts_cost'    => 'nullable|numeric|min:0',
            'service_cost'  => 'nullable|numeric|min:0',
        ]);
        $booking = Booking::where('technician_id', auth()->id())->findOrFail($id);
        $diagnosisFee = $request->diagnosis_fee ?? 0;
        $partsCost    = $request->parts_cost ?? 0;
        $serviceCost  = $request->service_cost ?? 0;
        $booking->update([
            'status'        => 'diagnosing',
            'diagnosis'     => $request->diagnosis,
            'diagnosis_fee' => $diagnosisFee,
            'parts_cost'    => $partsCost,
            'service_cost'  => $serviceCost,
            'total_cost'    => $partsCost + $serviceCost,
        ]);
        return back()->with('success', 'Diagnosa & estimasi biaya berhasil disimpan!');
    }

    public function complete(Request $request, $id)
    {
        $request->validate([
            'solution_applied' => 'required|string|max:2000',
        ]);
        $booking = Booking::where('technician_id', auth()->id())->findOrFail($id);
        $booking->update([
            'status'           => 'completed',
            'solution_applied' => $request->solution_applied,
            'actual_end_at'    => now(),
        ]);
        return back()->with('success', 'Pekerjaan selesai! Terima kasih.');
    }

    /**
     * Teknisi memperbarui status perbaikan secara manual.
     * Status yang bisa dipilih: in_progress, diagnosing, repairing, testing, completed.
     * Log perubahan otomatis dicatat oleh BookingObserver.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:in_progress,diagnosing,repairing,testing,completed',
            'notes'  => 'nullable|string|max:500',
        ]);

        $booking = Booking::where('technician_id', auth()->id())->findOrFail($id);

        // Status completed hanya bisa setelah ada diagnosis
        if ($request->status === 'completed' && !$booking->diagnosis) {
            return back()->with('error', 'Harap isi diagnosa terlebih dahulu sebelum menyelesaikan pekerjaan.');
        }

        $booking->update([
            'status'      => $request->status,
            'admin_notes' => $request->notes,
        ]);

        return back()->with('success', 'Status perbaikan berhasil diperbarui ke: ' . strtoupper(str_replace('_', ' ', $request->status)));
    }
}

