<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        // View consultations assigned to technician
        return response()->json(['message' => 'Technician consultations list']);
    }

    public function show($id)
    {
        // View consultation details and message thread
        return response()->json(['message' => "Technician consultation detail for ID: {$id}"]);
    }

    public function reply(Request $request, $id)
    {
        // Send a reply message in the thread
        return response()->json(['message' => "Technician message sent on consultation {$id}"]);
    }

    public function resolve($id)
    {
        // Mark consultation as resolved
        return response()->json(['message' => "Consultation {$id} marked as resolved"]);
    }
}
