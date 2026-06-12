<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TechnicianProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = User::where('role', 'technician')
            ->with(['technicianProfile'])
            ->withCount(['bookingsAsTechnician as active_jobs_count' => function ($query) {
                $query->whereNotIn('status', ['completed', 'delivered', 'cancelled']);
            }])
            ->paginate(15);

        return view('admin.technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('admin.technicians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'nullable|string|max:1000',
            'specializations' => 'nullable|array',
            'specializations.*' => 'string',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'technician',
                'is_active' => true,
            ]);

            TechnicianProfile::create([
                'user_id' => $user->id,
                'bio' => $request->bio,
                'specializations' => $request->specializations ?? [],
                'status' => 'available',
                'rating_avg' => 5.0,
                'total_jobs_done' => 0,
            ]);

            DB::commit();

            return redirect()->route('admin.technicians.index')->with('success', 'Teknisi baru berhasil didaftarkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => 'Gagal mendaftarkan teknisi: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $technician = User::where('role', 'technician')
            ->with(['technicianProfile', 'bookingsAsTechnician.customer', 'reviewsAsTechnician.customer'])
            ->findOrFail($id);
        
        return view('admin.technicians.show', compact('technician'));
    }

    public function edit($id)
    {
        $technician = User::where('role', 'technician')->with('technicianProfile')->findOrFail($id);
        return view('admin.technicians.create', compact('technician'));
    }

    public function update(Request $request, $id)
    {
        $technician = User::where('role', 'technician')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $technician->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'bio' => 'nullable|string|max:1000',
            'specializations' => 'nullable|array',
            'specializations.*' => 'string',
            'status' => 'required|in:available,busy,off',
        ]);

        try {
            DB::beginTransaction();

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $technician->update($userData);

            $technician->technicianProfile()->updateOrCreate(
                ['user_id' => $technician->id],
                [
                    'bio' => $request->bio,
                    'specializations' => $request->specializations ?? [],
                    'status' => $request->status,
                ]
            );

            DB::commit();

            return redirect()->route('admin.technicians.index')->with('success', 'Data teknisi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => 'Gagal memperbarui data teknisi: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $technician = User::where('role', 'technician')->findOrFail($id);
        $technician->update(['is_active' => false]);

        return redirect()->route('admin.technicians.index')->with('success', 'Teknisi berhasil dinonaktifkan.');
    }
}
