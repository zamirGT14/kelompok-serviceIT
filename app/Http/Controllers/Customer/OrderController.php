<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // View customer's spare part purchase orders
        return response()->json(['message' => 'Customer orders list']);
    }

    public function show($id)
    {
        // View order details and items
        return response()->json(['message' => "Customer order detail for ID: {$id}"]);
    }

    public function checkout(Request $request)
    {
        // Place spare part order from cart items
        return response()->json(['message' => 'Order checkout successful']);
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        // Upload photo image of receipt payment proof
        return response()->json(['message' => "Payment proof uploaded for order {$id}"]);
    }

    public function cancel($id)
    {
        // Cancel unpaid order
        return response()->json(['message' => "Order {$id} cancelled"]);
    }
}
