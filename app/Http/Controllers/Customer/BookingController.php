<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        // View authenticated customer's booking history
        return response()->json(['message' => 'Customer own bookings list']);
    }

    public function show($id)
    {
        // View detailed status tracker for booking
        return response()->json(['message' => "Customer booking detail for ID: {$id}"]);
    }

    public function store(Request $request)
    {
        // Store booking request (submits device type, brand, problem, location, address)
        return response()->json(['message' => 'Booking request submitted successfully']);
    }

    public function cancel(Request $request, $id)
    {
        // Cancel a booking request
        return response()->json(['message' => "Booking {$id} cancelled"]);
    }

    public function addReview(Request $request, $id)
    {
        // Add review rating and comment
        return response()->json(['message' => "Review submitted for booking {$id}"]);
    }
}
