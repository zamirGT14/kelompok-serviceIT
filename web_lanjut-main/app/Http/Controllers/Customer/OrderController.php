<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('customer_id', auth()->id())
            ->with(['items.product'])
            ->latest()
            ->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('customer_id', auth()->id())
            ->with(['items.product', 'payments'])
            ->findOrFail($id);
        return view('customer.orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_name' => 'required|string|max:100',
            'shipping_phone' => 'required|string|max:20',
            //'shipping_province' => 'required|exists:provinces,id',
            'shipping_city' => 'required|exists:regencies,id',
            'shipping_district' => 'required|exists:districts,id',
            'shipping_village' => 'required|exists:villages,id',
            'shipping_address' => 'required|string|max:500',
            'shipping_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $orderItemsData = [];

            // Fetch products and check stock
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    return back()->withErrors(['message' => 'Stok produk ' . $product->name . ' tidak mencukupi. Tersisa: ' . $product->stock]);
                }

                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Fixed shipping cost for simplicity
            $shippingCost = 15000; 
            $discount = 0;
            $total = $subtotal + $shippingCost - $discount;

            //$province = \App\Models\Province::findOrFail($request->shipping_province);
            $regency = \App\Models\Regency::findOrFail($request->shipping_city);
            $district = \App\Models\District::findOrFail($request->shipping_district);
            $village = \App\Models\Village::findOrFail($request->shipping_village);

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'customer_id' => auth()->id(),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'payment_status' => 'unpaid',
                'shipping_method' => $request->shipping_method,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                //'shipping_province' => $province->name,
                'shipping_city' => $regency->name,
                'shipping_district' => $district->name,
                'shipping_village' => $village->name,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            foreach ($orderItemsData as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            DB::commit();

            return redirect()->route('customer.orders.show', $order->id)
                ->with('success', 'Order berhasil dibuat! Silakan unggah bukti pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => 'Terjadi kesalahan saat checkout: ' . $e->getMessage()]);
        }
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|in:transfer,qris,cash',
            'bank_name' => 'required_if:payment_method,transfer|nullable|string|max:100',
            'sender_name' => 'required|string|max:100',
            'proof_photo' => 'required|image|max:2048',
        ]);

        $order = Order::where('customer_id', auth()->id())->findOrFail($id);

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Order ini sudah lunas.');
        }

        $proofPath = $request->file('proof_photo')->store('payments', 'public');

        // Create polymorphic Payment
        Payment::create([
            'payment_number' => 'PAY-' . strtoupper(uniqid()),
            'payable_type' => Order::class,
            'payable_id' => $order->id,
            'customer_id' => auth()->id(),
            'amount' => $order->total,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'proof_path' => $proofPath,
            'bank_name' => $request->bank_name,
            'sender_name' => $request->sender_name,
        ]);

        // Update order status to waiting verification
        $order->update([
            'payment_status' => 'waiting_verification',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan memverifikasi secepatnya.');
    }

    public function cancel($id)
    {
        $order = Order::where('customer_id', auth()->id())->findOrFail($id);

        if ($order->status !== 'pending' || $order->payment_status !== 'unpaid') {
            return back()->with('error', 'Order tidak dapat dibatalkan.');
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_reason' => 'Dibatalkan oleh customer',
        ]);

        return back()->with('success', 'Order berhasil dibatalkan.');
    }
}
