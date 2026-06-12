<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::where('customer_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('customer.consultations.index', compact('consultations'));
    }

    public function show($id)
    {
        $consultation = Consultation::where('customer_id', auth()->id())
            ->with(['messages.sender', 'technician'])
            ->findOrFail($id);
        return view('customer.consultations.show', compact('consultation'));
    }

    public function create()
    {
        return view('customer.consultations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'device_category' => 'required|string|max:100',
            'priority' => 'required|in:normal,urgent',
            'description' => 'required|string|max:2000',
        ]);

        $consultation = Consultation::create([
            'consultation_number' => 'CN-' . strtoupper(uniqid()),
            'customer_id' => auth()->id(),
            'title' => $request->title,
            'device_category' => $request->device_category,
            'priority' => $request->priority,
            'description' => $request->description,
            'status' => 'open',
        ]);

        return redirect()->route('customer.consultations.show', $consultation->id)
            ->with('success', 'Konsultasi berhasil dibuat! Nomor tiket: ' . $consultation->consultation_number);
    }

    public function sendMessage(Request $request, $id)
    {
        $consultation = Consultation::where('customer_id', auth()->id())->findOrFail($id);
        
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

        // Keep status open or change to in_progress if active
        if ($consultation->status === 'open') {
            $consultation->update(['status' => 'open']);
        }

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    public function close($id)
    {
        $consultation = Consultation::where('customer_id', auth()->id())->findOrFail($id);
        $consultation->update(['status' => 'closed']);
        return back()->with('success', 'Konsultasi telah ditutup.');
    }
}
