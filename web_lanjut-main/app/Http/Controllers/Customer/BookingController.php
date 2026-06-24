<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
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
            ->with('service', 'technician', 'category', 'statusLogs.changer', 'review', 'photos', 'payments')
            ->findOrFail($id);
        return view('customer.bookings.show', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'service_id' => 'nullable|array',
            'service_id.*' => 'exists:services,id',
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

        if ($request->location_type === 'on_site') {
            $districtName = \App\Models\District::find($request->district)?->name ?? '';
            $villageName = \App\Models\Village::find($request->village)?->name ?? '';
            $finalAddress = $request->service_address . ' (Kel. ' . $villageName . ', Kec. ' . $districtName . ')'; 
        }

        $serviceId = null;
        $serviceIds = null;

        if ($request->has('service_id') && is_array($request->service_id)) {
            if (count($request->service_id) === 1) {
                // If only one is selected, store it in service_id to maintain backward compatibility
                $serviceId = $request->service_id[0];
            } elseif (count($request->service_id) > 1) {
                // If multiple are selected, store as JSON array
                $serviceIds = $request->service_id;
            }
        }

        $booking = Booking::create([
            'booking_number' => 'BK-' . strtoupper(uniqid()),
            'customer_id' => auth()->id(),
            'service_category_id' => $request->service_category_id,
            'service_id' => $serviceId,
            'service_ids' => $serviceIds,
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

    /**
     * Upload bukti pembayaran untuk biaya service (setelah teknisi menentukan biaya).
     */
    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_type'   => 'required|in:full,diagnosis_only',
            'payment_method' => 'required|in:transfer,qris,cash',
            'bank_name'      => 'required_if:payment_method,transfer|nullable|string|max:100',
            'sender_name'    => 'required|string|max:100',
            'proof_photo'    => 'required|image|max:2048',
        ]);

        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);

        // Pastikan booking sudah dalam tahap diagnosing dan belum lunas
        if (!in_array($booking->status, ['diagnosing', 'repairing', 'testing', 'completed'])) {
            return back()->with('error', 'Pembayaran belum bisa dilakukan. Tunggu hingga teknisi selesai diagnosa.');
        }

        if ($booking->payment_status === 'paid') {
            return back()->with('error', 'Booking ini sudah lunas.');
        }

        // Tentukan nominal berdasarkan jenis pembayaran
        $amount = ($request->payment_type === 'diagnosis_only')
            ? ($booking->diagnosis_fee ?? 0)
            : ($booking->total_cost ?? 0);

        $proofPath = $request->file('proof_photo')->store('payments/bookings', 'public');

        // Buat record Payment (polymorphic ke Booking)
        Payment::create([
            'payment_number'  => 'PAY-BK-' . strtoupper(uniqid()),
            'payable_type'    => Booking::class,
            'payable_id'      => $booking->id,
            'customer_id'     => auth()->id(),
            'amount'          => $amount,
            'payment_method'  => $request->payment_method,
            'status'          => 'pending',
            'proof_path'      => $proofPath,
            'bank_name'       => $request->bank_name,
            'sender_name'     => $request->sender_name,
        ]);

        // Update status pembayaran booking
        $booking->update([
            'payment_status' => 'waiting_verification',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan memverifikasi secepatnya.');
    }

    /**
     * Batalkan booking.
     * - Jika status pending/confirmed: langsung batalkan tanpa bayar.
     * - Jika status diagnosing ke atas: wajib upload bukti bayar biaya diagnosa dulu.
     */
    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);

        if (in_array($booking->status, ['pending', 'confirmed'])) {
            // Pembatalan langsung tanpa biaya
            $booking->update([
                'status'           => 'cancelled',
                'cancelled_reason' => $request->input('cancelled_reason', 'Dibatalkan oleh customer'),
            ]);
            return redirect()->route('customer.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
        }

        if ($booking->status === 'diagnosing') {
            return back()->with('error', 'Booking sudah dalam tahap diagnosa. Silakan unggah bukti pembayaran biaya diagnosa untuk membatalkan booking.');
        }

        return back()->with('error', 'Booking tidak bisa dibatalkan pada status ini.');
    }

    /**
     * Batalkan booking setelah membayar biaya diagnosa.
     */
    public function cancelWithDiagnosisFee(Request $request, $id)
    {
        $request->validate([
            'cancelled_reason' => 'nullable|string|max:500',
            'payment_method'   => 'required|in:transfer,qris,cash',
            'bank_name'        => 'required_if:payment_method,transfer|nullable|string|max:100',
            'sender_name'      => 'required|string|max:100',
            'proof_photo'      => 'required|image|max:2048',
        ]);

        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);

        if ($booking->status !== 'diagnosing') {
            return back()->with('error', 'Pembatalan dengan biaya diagnosa hanya bisa dilakukan saat status diagnosing.');
        }

        $diagnosisFee = $booking->diagnosis_fee ?? 0;

        // Simpan bukti pembayaran biaya diagnosa
        $proofPath = $request->file('proof_photo')->store('payments/bookings', 'public');

        Payment::create([
            'payment_number'  => 'PAY-DIAG-' . strtoupper(uniqid()),
            'payable_type'    => Booking::class,
            'payable_id'      => $booking->id,
            'customer_id'     => auth()->id(),
            'amount'          => $diagnosisFee,
            'payment_method'  => $request->payment_method,
            'status'          => 'pending',
            'proof_path'      => $proofPath,
            'bank_name'       => $request->bank_name,
            'sender_name'     => $request->sender_name,
        ]);

        // Tandai booking sebagai cancelled, menunggu verifikasi pembayaran diagnosa
        $booking->update([
            'status'                    => 'cancelled',
            'cancelled_reason'          => $request->input('cancelled_reason', 'Dibatalkan oleh customer setelah diagnosa'),
            'cancellation_payment_type' => 'diagnosis_only',
            'payment_status'            => 'waiting_verification',
        ]);

        return redirect()->route('customer.bookings.index')
            ->with('success', 'Booking berhasil dibatalkan. Bukti pembayaran biaya diagnosa sedang diverifikasi.');
    }

    public function addReview(Request $request, $id)
    {
        $booking = Booking::where('customer_id', auth()->id())->findOrFail($id);
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);
        Review::create([
            'booking_id'    => $booking->id,
            'customer_id'   => auth()->id(),
            'technician_id' => $booking->technician_id,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
        ]);
        return back()->with('success', 'Review berhasil dikirim. Terima kasih!');
    }

    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)->with('services')->get();
        return view('customer.bookings.create', compact('categories'));
    }
}
