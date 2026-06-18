@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.orders.index') }}" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 hover:bg-slate-700 transition-colors text-slate-300">
                ←
            </a>
            <div>
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Detail Pesanan</h1>
                <p class="text-sm text-slate-400 mt-1 font-mono">No Order: {{ $order->order_number }}</p>
            </div>
        </div>
        <div class="flex gap-2">
            @php
                $orderStatuses = [
                    'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'paid' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'processing' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'shipped' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                    'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $orderStatusClass = $orderStatuses[$order->status] ?? 'bg-slate-850 text-slate-400';

                $paymentStatuses = [
                    'unpaid' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                    'uploaded' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'waiting_verification' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'paid' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'failed' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $payStatusClass = $paymentStatuses[$order->payment_status] ?? 'bg-slate-850 text-slate-400';
            @endphp
            <span class="px-3 py-1 rounded-lg border font-bold text-xs uppercase {{ $orderStatusClass }}">
                Pesanan: {{ $order->status }}
            </span>
            <span class="px-3 py-1 rounded-lg border font-bold text-xs uppercase {{ $payStatusClass }}">
                Bayar: {{ str_replace('_', ' ', $order->payment_status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Side - Order Items & Shipping Address (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md p-6">
                <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4 border-b border-slate-800 pb-3">Daftar Item Sparepart</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                            <tr>
                                <th class="px-4 py-3">Nama Produk</th>
                                <th class="px-4 py-3">SKU</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-slate-850/30 transition-colors">
                                    <td class="px-4 py-3 font-semibold text-slate-200">
                                        {{ $item->product_name }}
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-400">
                                        {{ $item->product_sku }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-200">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-slate-200">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-200 font-semibold">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Shipping Address Details -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md p-6 space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Pengiriman</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-2">
                        <div>
                            <span class="text-slate-500 block text-xs">Penerima</span>
                            <span class="text-slate-200 font-semibold">{{ $order->shipping_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Nomor Telepon</span>
                            <span class="text-slate-200 font-semibold">{{ $order->shipping_phone }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Metode Pengiriman</span>
                            <span class="text-slate-200 font-semibold uppercase">{{ $order->shipping_method }}</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div>
                            <span class="text-slate-500 block text-xs">Alamat Pengiriman</span>
                            <span class="text-slate-200">
                                {{ $order->shipping_address }}<br>
                                {{ $order->shipping_village }}, {{ $order->shipping_district }}<br>
                                {{ $order->shipping_city }}, {{ $order->shipping_province }}
                            </span>
                        </div>
                        @if($order->notes)
                            <div>
                                <span class="text-slate-500 block text-xs">Catatan Pelanggan</span>
                                <span class="text-slate-300 italic">"{{ $order->notes }}"</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Summary, Status & Tracking Updates (1 col) -->
        <div class="space-y-6">
            <!-- Order Summary -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Ringkasan Tagihan</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Subtotal Sparepart</span>
                        <span class="text-slate-200 font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Biaya Ongkos Kirim</span>
                        <span class="text-slate-200 font-semibold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-400">
                            <span>Diskon</span>
                            <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="border-t border-slate-800 pt-3 flex justify-between text-base font-bold">
                        <span class="text-slate-100">Total Tagihan</span>
                        <span class="text-indigo-400">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Update Status Form -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Kelola Status Pesanan</h2>
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Status Baru</label>
                        <select name="status" id="status" onchange="toggleInputs(this.value)"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped (Kirim)</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                        </select>
                    </div>

                    <!-- Tracking Input (shipped only) -->
                    <div id="tracking-input-wrapper" class="{{ $order->status === 'shipped' ? '' : 'hidden' }}">
                        <label for="tracking_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor Resi Pengiriman</label>
                        <input type="text" name="tracking_number" id="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                            placeholder="Contoh: JNE123456789">
                    </div>

                    <!-- Cancelled Reason Input (cancelled only) -->
                    <div id="cancelled-reason-wrapper" class="{{ $order->status === 'cancelled' ? '' : 'hidden' }}">
                        <label for="cancelled_reason" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alasan Pembatalan</label>
                        <textarea name="cancelled_reason" id="cancelled_reason" rows="2"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                            placeholder="Tulis alasan pembatalan pesanan...">{{ old('cancelled_reason', $order->cancelled_reason) }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 rounded-xl text-sm transition-colors shadow-md shadow-indigo-500/10">
                        Update Status Pesanan
                    </button>
                </form>

                @if($order->status === 'shipped' && $order->tracking_number)
                    <div class="mt-4 pt-4 border-t border-slate-800 text-sm">
                        <span class="text-slate-500 block text-xs">Resi Aktif</span>
                        <span class="text-slate-200 font-mono font-bold">{{ $order->tracking_number }}</span>
                    </div>
                @endif
            </div>

            <!-- Related Payments History -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Riwayat Pembayaran</h2>
                @if($order->payments->isEmpty())
                    <p class="text-slate-500 text-xs text-center py-4">Belum ada bukti pembayaran diunggah.</p>
                @else
                    <div class="space-y-3">
                        @foreach($order->payments as $payment)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-3 flex justify-between items-center">
                                <div class="text-xs">
                                    <div class="font-bold font-mono text-slate-200">{{ $payment->payment_number }}</div>
                                    <div class="text-indigo-400 font-semibold mt-1">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $payment->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <div class="text-right flex flex-col items-end gap-1.5">
                                    @php
                                        $payStatusColors = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'uploaded' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'confirmed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'rejected' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $payClass = $payStatusColors[$payment->status] ?? 'bg-slate-800 text-slate-500';
                                    @endphp
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full border {{ $payClass }}">
                                        {{ strtoupper($payment->status) }}
                                    </span>
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="text-[10px] bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-2 py-1 rounded border border-slate-700 transition-colors">
                                        Detail Verifikasi
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function toggleInputs(statusVal) {
        const trackingWrapper = document.getElementById('tracking-input-wrapper');
        const cancelledWrapper = document.getElementById('cancelled-reason-wrapper');
        
        if (statusVal === 'shipped') {
            trackingWrapper.classList.remove('hidden');
            cancelledWrapper.classList.add('hidden');
        } else if (statusVal === 'cancelled') {
            trackingWrapper.classList.add('hidden');
            cancelledWrapper.classList.remove('hidden');
        } else {
            trackingWrapper.classList.add('hidden');
            cancelledWrapper.classList.add('hidden');
        }
    }
</script>
@endsection
