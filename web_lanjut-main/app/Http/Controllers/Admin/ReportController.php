<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RevenueExport;
use App\Exports\BookingExport;

class ReportController extends Controller
{
    public function revenueReport(Request $request)
    {
        // Totals
        $bookingTotal = Booking::where('payment_status', 'paid')->sum('total_cost');
        $orderTotal = Order::where('payment_status', 'paid')->sum('total');
        $totalRevenue = $bookingTotal + $orderTotal;

        // Group by month (bookings & orders combined)
        $monthlyRevenue = Booking::where('payment_status', 'paid')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('SUM(total_cost) as total'))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        $bookings = Booking::where('payment_status', 'paid')->latest()->take(100)->get();
        $orders = Order::where('payment_status', 'paid')->latest()->take(100)->get();

        return view('admin.reports.index', compact('totalRevenue', 'monthlyRevenue', 'bookings', 'orders', 'bookingTotal', 'orderTotal'));
    }

    public function bookingReport(Request $request)
    {
        $statusCounts = Booking::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $categoryCounts = Booking::select('service_category_id', DB::raw('count(*) as count'))
            ->with('category')
            ->groupBy('service_category_id')
            ->get();

        $bookings = Booking::with(['customer', 'technician', 'category'])->latest()->paginate(15);

        return view('admin.reports.bookings', compact('statusCounts', 'categoryCounts', 'bookings'));
    }

    public function technicianReport(Request $request)
    {
        $technicians = User::where('role', 'technician')
            ->with(['technicianProfile'])
            ->withCount(['bookingsAsTechnician as jobs_count' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->get()
            ->map(function ($tech) {
                $revenue = Booking::where('technician_id', $tech->id)
                    ->where('payment_status', 'paid')
                    ->sum('total_cost');
                $tech->revenue_generated = $revenue;
                return $tech;
            });

        return view('admin.reports.technicians', compact('technicians'));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:revenue,booking,technician',
        ]);

        $report_type = $request->report_type;
        $data = ['report_type' => $report_type];

        if ($report_type === 'revenue') {
            $data['bookings'] = Booking::where('payment_status', 'paid')->get();
            $data['orders'] = Order::where('payment_status', 'paid')->get();
        } elseif ($report_type === 'booking') {
            $data['bookings'] = Booking::with('customer', 'category')->latest()->get();
        } elseif ($report_type === 'technician') {
            $data['technicians'] = User::where('role', 'technician')->with('technicianProfile')->get();
        }

        $pdf = Pdf::loadView('admin.reports.pdf', $data);
        return $pdf->download('laporan-' . $report_type . '-' . date('d-m-Y') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:revenue,booking',
        ]);

        $report_type = $request->report_type;

        if ($report_type === 'revenue') {
            return Excel::download(new RevenueExport, 'laporan-pendapatan-' . date('d-m-Y') . '.xlsx');
        } else {
            return Excel::download(new BookingExport, 'laporan-booking-' . date('d-m-Y') . '.xlsx');
        }
    }
}
