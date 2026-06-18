<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['customer', 'payable']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('payment_number', 'like', '%' . $search . '%')
                  ->orWhere('sender_name', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['customer', 'payable', 'confirmer'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function verify($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status === 'confirmed') {
            return back()->withErrors(['message' => 'Pembayaran ini sudah diverifikasi sebelumnya.']);
        }

        $payment->update([
            'status' => 'confirmed',
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now(),
            'paid_at' => now(),
        ]);

        // Update payable (Order or Booking)
        if ($payment->payable) {
            $payment->payable->update([
                'payment_status' => 'paid'
            ]);

            // If it's a Booking and status is pending, we can keep it as confirmed or status changes. But payment_status is key.
            // If it's an Order, we can set status to paid (but paid is in the Order status enum too, so we can set status to paid if status is pending).
            if ($payment->payable_type === \App\Models\Order::class && $payment->payable->status === 'pending') {
                $payment->payable->update([
                    'status' => 'processing' // change order status to processing once paid
                ]);
            }
        }

        return redirect()->route('admin.payments.show', $payment->id)->with('success', 'Pembayaran berhasil dikonfirmasi dan status tagihan diperbarui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'reject_reason' => 'required|string|max:255',
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->status === 'confirmed') {
            return back()->withErrors(['message' => 'Tidak bisa menolak pembayaran yang sudah dikonfirmasi.']);
        }

        $payment->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason,
        ]);

        // Update payable (Order or Booking)
        if ($payment->payable) {
            $payment->payable->update([
                'payment_status' => 'failed'
            ]);
        }

        return redirect()->route('admin.payments.show', $payment->id)->with('success', 'Pembayaran ditolak.');
    }
}
