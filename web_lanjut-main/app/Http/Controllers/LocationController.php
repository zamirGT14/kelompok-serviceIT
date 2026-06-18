<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Get all regencies in a province.
     */
    public function getRegencies($province_id)
    {
        $regencies = Regency::where('province_id', $province_id)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($regencies);
    }

    /**
     * Get all districts (Kecamatan) in a regency.
     */
    public function getDistricts($regency_id)
    {
        $districts = District::where('regency_id', $regency_id)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($districts);
    }

    /**
     * Get all districts (Kecamatan) in Samarinda (Regency ID: 6472).
     */
    public function getSamarindaDistricts()
    {
        $districts = District::where('regency_id', '6472')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($districts);
    }

    /**
     * Get all villages (Kelurahan) in a district.
     */
    public function getVillages($district_id)
    {
        $villages = Village::where('district_id', $district_id)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($villages);
    }
}
