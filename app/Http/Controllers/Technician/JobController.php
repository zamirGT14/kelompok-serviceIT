<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        // View jobs assigned to the technician
        return response()->json(['message' => 'Technician assigned jobs list']);
    }

    public function show($id)
    {
        // View detail of assigned job
        return response()->json(['message' => "Technician job detail for ID: {$id}"]);
    }

    public function start($id)
    {
        // Mark job as in progress
        return response()->json(['message' => "Job {$id} started"]);
    }

    public function diagnose(Request $request, $id)
    {
        // Save technician diagnosis and parts requirement list
        return response()->json(['message' => "Job {$id} diagnosis recorded successfully"]);
    }

    public function complete(Request $request, $id)
    {
        // Save solution details and mark job as completed
        return response()->json(['message' => "Job {$id} completed successfully"]);
    }
}
