<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        // List all bookings with pagination, filter, and search
        return response()->json(['message' => 'Admin Booking list']);
    }

    public function show($id)
    {
        // Show detailed booking with photos and logs
        return response()->json(['message' => "Admin Booking detail for ID: {$id}"]);
    }

    public function assignTechnician(Request $request, $id)
    {
        // Assign a technician manually
        return response()->json(['message' => "Technician assigned to booking {$id}"]);
    }

    public function updateStatus(Request $request, $id)
    {
        // Update booking status
        return response()->json(['message' => "Booking {$id} status updated"]);
    }

    public function updateCost(Request $request, $id)
    {
        // Update costs (parts, service, total)
        return response()->json(['message' => "Booking {$id} costs updated"]);
    }
}
