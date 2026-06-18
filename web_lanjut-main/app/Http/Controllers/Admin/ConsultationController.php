<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with(['customer', 'technician']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('consultation_number', 'like', '%' . $search . '%')
                  ->orWhere('title', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $consultations = $query->latest()->paginate(15)->withQueryString();

        return view('admin.consultations.index', compact('consultations'));
    }

    public function show($id)
    {
        $consultation = Consultation::with(['customer', 'technician', 'messages.sender'])->findOrFail($id);
        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->with('technicianProfile')
            ->get();

        return view('admin.consultations.show', compact('consultation', 'technicians'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'assigned_technician_id' => 'required|exists:users,id',
        ]);

        $consultation = Consultation::findOrFail($id);
        
        // Ensure user is actually a technician
        $technician = User::where('role', 'technician')->findOrFail($request->assigned_technician_id);

        $consultation->update([
            'assigned_technician_id' => $technician->id,
            'status' => 'in_progress' // since the status starts as open, change to in_progress upon assignment
        ]);

        return back()->with('success', 'Teknisi berhasil ditugaskan untuk konsultasi ini.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);

        $consultation = Consultation::findOrFail($id);
        $consultation->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status tiket konsultasi berhasil diperbarui.');
    }
}
