<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        // List technicians with specialization and availability status
        return response()->json(['message' => 'Admin Technician list']);
    }

    public function show($id)
    {
        // Show technician performance, rating, and active workload
        return response()->json(['message' => "Admin Technician detail for ID: {$id}"]);
    }

    public function store(Request $request)
    {
        // Create new technician
        return response()->json(['message' => 'Technician profile created successfully']);
    }

    public function update(Request $request, $id)
    {
        // Update technician details/specializations
        return response()->json(['message' => "Technician {$id} updated successfully"]);
    }

    public function destroy($id)
    {
        // Deactivate/delete technician
        return response()->json(['message' => "Technician {$id} deleted/deactivated"]);
    }
}
