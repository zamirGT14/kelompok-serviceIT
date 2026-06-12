<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        // Get customer's consultation history
        return response()->json(['message' => 'Customer consultation tickets list']);
    }

    public function show($id)
    {
        // View thread of message replies for a consultation ticket
        return response()->json(['message' => "Consultation ticket {$id} message thread"]);
    }

    public function store(Request $request)
    {
        // Create a new consultation ticket
        return response()->json(['message' => 'Consultation ticket created successfully']);
    }

    public function sendMessage(Request $request, $id)
    {
        // Append a message to the consultation ticket thread
        return response()->json(['message' => "Message sent on ticket {$id}"]);
    }

    public function close($id)
    {
        // Close a consultation ticket
        return response()->json(['message' => "Consultation ticket {$id} closed"]);
    }
}
