<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Review;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $activeBookings = Booking::where('customer_id', $user->id)
            ->whereNotIn('status', ['completed', 'delivered', 'cancelled'])
            ->with('service', 'technician', 'category')
            ->latest()
            ->take(5)
            ->get();
        $recentBookings = Booking::where('customer_id', $user->id)
            ->latest()
            ->take(10)
            ->get();
        $totalBookings = Booking::where('customer_id', $user->id)->count();
        $completedBookings = Booking::where('customer_id', $user->id)->where('status', 'completed')->count();
        $activeCount = Booking::where('customer_id', $user->id)->whereNotIn('status', ['completed', 'delivered', 'cancelled'])->count();
        
        return view('customer.dashboard', compact('activeBookings', 'recentBookings', 'totalBookings', 'completedBookings', 'activeCount'));
    }

    public function index()
    {
        $bookings = Booking::where('customer_id', auth()->id())
            ->with('service', 'technician', 'category')
            ->latest()
            ->paginate(10);
        return view('customer.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::where('customer_id', auth()->id())
            ->with('service', 'technician', 'category', 'statusLogs.changer', 'review', 'photos')
            ->findOrFail($id);
        return view('customer.bookings.show', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'service_id' => 'nullable|exists:services,id',
            //'device_type' => 'required|string|max:100',
            'device_brand' => 'required|string|max:100',
            'device_model' => 'nullable|string|max:100',
            'problem_description' => 'required|string|max:2000',
            'location_type' => 'required|in:in_store,on_site',
            'district' => 'required_if:location_type,on_site|nullable|exists:districts,id',
            'village' => 'required_if:location_type,on_site|nullable|exists:villages,id',
            'service_address' => 'required_if:location_type,on_site|nullable|string|max:500',
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required|string',
        ]);

        $finalAddress = $request->service_address;

        // Jika layanan On-Site (panggil ke rumah), gabungkan alamat dengan Kecamatan & Kelurahan
        if ($request->location_type === 'on_site') {
            $districtName = \App\Models\District::find($request->district)?->name ?? '';
            $villageName = \App\Models\Village::find($request->village)?->name ?? '';
            
            // Gabungkan menjadi satu kalimat agar bisa masuk ke kolom service_address
            $finalAddress = $request->service_address . ' (Kel. ' . $villageName . ', Kec. ' . $districtName . ')'; }

        $booking = Booking::create([
            'booking_number' => 'BK-' . strtoupper(uniqid()),
            'customer_id' => auth()->id(),
            'service_category_id' => $request->service_category_id,
            'service_id' => $request->service_id,
            //'device_type' => $request->device_type,
            'device_brand' => $request->device_brand,
            'device_model' => $request->device_model,
            'problem_description' => $request->problem_description,
            'location_type' => $request->location_type,
            'service_address' => $finalAddress,
            'scheduled_date' => $request->scheduled_date,
            'scheduled_time' => $request->scheduled_time,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('customer.bookings.show', $booking->id)
            ->with('success', 'Booking berhasil dibuat! Nomor booking: ' . $booking->booking_number);
    }

    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Booking tidak bisa dibatalkan pada status ini.');
        }
        $booking->update([
            'status' => 'cancelled',
            'cancelled_reason' => $request->input('cancelled_reason', 'Dibatalkan oleh customer'),
        ]);
        return redirect()->route('customer.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    public function addReview(Request $request, $id)
    {
        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);
        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => auth()->id(),
            'technician_id' => $booking->technician_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);
        return back()->with('success', 'Review berhasil dikirim. Terima kasih!');
    }

    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)->with('services')->get();
        return view('customer.bookings.create', compact('categories'));
    }
}
