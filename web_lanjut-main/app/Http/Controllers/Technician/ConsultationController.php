<?php
namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::where('assigned_technician_id', auth()->id())
            ->with('customer')
            ->latest()
            ->paginate(10);

        return view('technician.consultations.index', compact('consultations'));
    }

    public function show($id)
    {
        $consultation = Consultation::where('assigned_technician_id', auth()->id())
            ->with(['customer', 'messages.sender'])
            ->findOrFail($id);

        return view('technician.consultations.show', compact('consultation'));
    }

    public function reply(Request $request, $id)
    {
        $consultation = Consultation::where('assigned_technician_id', auth()->id())->findOrFail($id);
        
        $request->validate([
            'message' => 'required|string|max:1500',
            'attachment' => 'nullable|image|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('consultations', 'public');
        }

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        // Automatically update consultation status to in_progress on technician reply
        if ($consultation->status === 'assigned') {
            $consultation->update(['status' => 'in_progress']);
        }

        return back()->with('success', 'Balasan pesan berhasil terkirim.');
    }

    public function resolve($id)
    {
        $consultation = Consultation::where('assigned_technician_id', auth()->id())->findOrFail($id);
        $consultation->update(['status' => 'resolved']);

        return back()->with('success', 'Tiket konsultasi berhasil ditandai sebagai resolved.');
    }
}
