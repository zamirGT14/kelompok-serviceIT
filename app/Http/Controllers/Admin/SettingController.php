<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Get all system settings grouped
        return response()->json(['message' => 'Admin settings list']);
    }

    public function update(Request $request)
    {
        // Bulk save key-value configurations
        return response()->json(['message' => 'System settings updated successfully']);
    }
}
