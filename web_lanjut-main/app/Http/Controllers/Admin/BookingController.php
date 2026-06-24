<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function dashboard()
    {
        $today = today();
        $startOfMonth = now()->startOfMonth();

        $totalBookingsToday = Booking::whereDate('created_at', $today)->count();
        
        // Revenue this month (paid bookings & orders)
        $bookingRevenue = Booking::where('payment_status', 'paid')
            ->where('updated_at', '>=', $startOfMonth)
            ->sum('total_cost');

        $orderRevenue = \App\Models\Order::where('payment_status', 'paid')
            ->where('updated_at', '>=', $startOfMonth)
            ->sum('total');

        $revenueThisMonth = $bookingRevenue + $orderRevenue;

        $activeBookingsCount = Booking::whereNotIn('status', ['completed', 'delivered', 'cancelled'])->count();
        $pendingBookingsCount = Booking::where('status', 'pending')->count();
        
        $techniciansAvailableCount = User::where('role', 'technician')
            ->whereHas('technicianProfile', function ($query) {
                $query->where('status', 'available');
            })
            ->count();

        $recentBookings = Booking::with(['customer', 'service', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $latestReviews = \App\Models\Review::with(['customer', 'technician', 'booking'])
            ->latest()
            ->take(5)
            ->get();

        $pendingConsultationsCount = \App\Models\Consultation::where('status', 'open')->count();
        $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
        $pendingPaymentsCount = \App\Models\Payment::whereIn('status', ['pending', 'uploaded'])->count();

        return view('admin.dashboard', compact(
            'totalBookingsToday',
            'revenueThisMonth',
            'activeBookingsCount',
            'pendingBookingsCount',
            'techniciansAvailableCount',
            'recentBookings',
            'latestReviews',
            'pendingConsultationsCount',
            'pendingOrdersCount',
            'pendingPaymentsCount'
        ));
    }

    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'technician', 'category', 'service']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('booking_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('scheduled_date', [$request->date_start, $request->date_end]);
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with([
            'customer.customerProfile', 
            'technician.technicianProfile', 
            'category', 
            'service', 
            'statusLogs.changer', 
            'review', 
            'photos', 
            'payments.confirmer'
        ])->findOrFail($id);

        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->with('technicianProfile')
            ->get();

        return view('admin.bookings.show', compact('booking', 'technicians'));
    }

    public function assignTechnician(Request $request, $id)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        $booking = Booking::findOrFail($id);
        $technician = User::where('role', 'technician')->findOrFail($request->technician_id);

        $booking->update([
            'technician_id' => $technician->id,
            'status' => 'confirmed', // Transition to confirmed/assigned
        ]);

        // Status log is automatically handled by BookingObserver

        return back()->with('success', 'Teknisi ' . $technician->name . ' berhasil ditugaskan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            // Admin hanya boleh mengubah ke status admin-level (konfirmasi / pembatalan)
            // Status perbaikan (in_progress, diagnosing, repairing, testing, completed)
            // HANYA dapat diubah oleh teknisi melalui halaman job mereka.
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes'  => 'nullable|string|max:500',
        ]);

        $booking = Booking::findOrFail($id);

        $booking->update([
            'status'      => $request->status,
            'admin_notes' => $request->notes,
        ]);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function updateCost(Request $request, $id)
    {
        $request->validate([
            'service_cost' => 'required|numeric|min:0',
            'parts_cost' => 'required|numeric|min:0',
            'payment_status' => 'required|in:unpaid,waiting_verification,partial,paid',
        ]);

        $booking = Booking::findOrFail($id);
        $totalCost = $request->service_cost + $request->parts_cost;

        $booking->update([
            'service_cost' => $request->service_cost,
            'parts_cost' => $request->parts_cost,
            'total_cost' => $totalCost,
            'payment_status' => $request->payment_status,
        ]);

        return back()->with('success', 'Rincian biaya berhasil diperbarui.');
    }
}
