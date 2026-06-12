<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Get technician calendar schedule
        return response()->json(['message' => 'Technician schedule list']);
    }

    public function update(Request $request)
    {
        // Update availability for dates
        return response()->json(['message' => 'Technician schedule availability updated']);
    }
}
