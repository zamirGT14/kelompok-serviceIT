@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Detail Pesanan</h1>
                <span class="font-mono text-xs bg-slate-950 px-2.5 py-1 rounded-lg border border-slate-800 text-indigo-400 font-semibold">{{ $order->order_number }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Dipesan pada {{ $order->created_at->format('d M Y H:i') }} WIB</p>
        </div>
        <div class="flex gap-2">
            @php
                $orderStatuses = [
                    'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'processing' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'shipped' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $color = $orderStatuses[$order->status] ?? 'bg-slate-800 text-slate-400';
            @endphp
            <span class="px-3 py-1.5 text-xs font-semibold rounded-full {{ $color }}">
                STATUS: {{ strtoupper($order->status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Details (Left side - 2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <!-- Order Items Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-slate-950 border-b border-slate-800">
                    <h2 class="font-outfit font-bold text-slate-200 text-sm">Daftar Barang</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950/40 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                            <tr>
                                <th class="px-6 py-3">Produk</th>
                                <th class="px-6 py-3 text-center">Qty</th>
                                <th class="px-6 py-3 text-right">Harga Satuan</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-200">{{ $item->product_name }}</div>
                                        <div class="text-[10px] text-slate-500 font-mono">SKU: {{ $item->product_sku }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-semibold text-slate-200">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Shipping Details -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Pengiriman</h2>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Nama Penerima</span>
                        <span class="text-slate-200 font-semibold">{{ $order->shipping_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Nomor Telepon</span>
                        <span class="text-slate-200 font-semibold">{{ $order->shipping_phone }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Metode Pengiriman</span>
                        <span class="text-slate-200 font-semibold capitalize">{{ str_replace('_', ' ', $order->shipping_method) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Kecamatan & Kelurahan</span>
                        <span class="text-slate-200 font-semibold">Kec. {{ $order->shipping_district }}, Kel. {{ $order->shipping_village }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Kota & Provinsi</span>
                        <span class="text-slate-200 font-semibold">{{ $order->shipping_city }}, {{ $order->shipping_province }}</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-800/50">
                    <span class="text-slate-500 block text-xs">Alamat Lengkap</span>
                    <p class="text-slate-200 text-sm mt-1 leading-relaxed">{{ $order->shipping_address }}</p>
                </div>

                @if($order->tracking_number)
                    <div class="pt-2 border-t border-slate-800/50">
                        <span class="text-slate-500 block text-xs">Nomor Resi Pengiriman</span>
                        <span class="text-indigo-400 font-mono font-bold text-sm">{{ $order->tracking_number }}</span>
                    </div>
                @endif
            </div>

            <!-- Upload Payment Proof Form -->
            @if($order->payment_status === 'unpaid' && $order->status === 'pending')
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-indigo-400 border-b border-slate-800 pb-3">Unggah Bukti Pembayaran</h2>
                    
                    <div class="bg-slate-950 rounded-xl p-4 border border-slate-850 space-y-2 text-xs text-slate-400 leading-relaxed">
                        <p class="font-bold text-slate-300">💵 Rekening Pembayaran:</p>
                        <p>Bank BCA - <strong>1234567890</strong> a.n. PT ITSMS Service</p>
                        <p>Bank Mandiri - <strong>0987654321</strong> a.n. PT ITSMS Service</p>
                    </div>

                    <form action="{{ route('customer.orders.payment-proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="payment_method" class="block text-xs font-semibold text-slate-400 mb-2">Metode Pembayaran</label>
                                <select name="payment_method" id="payment_method" required
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                    <option value="transfer">Bank Transfer</option>
                                    <option value="qris">QRIS / E-Wallet</option>
                                    <option value="cash">Cash on Delivery (COD)</option>
                                </select>
                            </div>

                            <div id="bank_container">
                                <label for="bank_name" class="block text-xs font-semibold text-slate-400 mb-2">Nama Bank / Wallet</label>
                                <input type="text" name="bank_name" id="bank_name"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                    placeholder="Contoh: BCA, Mandiri, GoPay">
                            </div>
                        </div>

                        <div>
                            <label for="sender_name" class="block text-xs font-semibold text-slate-400 mb-2">Nama Pengirim Rekening / Wallet</label>
                            <input type="text" name="sender_name" id="sender_name" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Nama sesuai bukti transfer">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-2">Foto / Screenshot Bukti Transfer</label>
                            <input type="file" name="proof_photo" accept="image/*" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                        </div>

                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold py-3 rounded-xl text-sm shadow-md transition-all">
                            Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            @endif

            <!-- Display Payment proof submissions -->
            @if($order->payments->isNotEmpty())
                <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-slate-950 border-b border-slate-800">
                        <h2 class="font-outfit font-bold text-slate-200 text-sm">Riwayat Unggah Pembayaran</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @foreach($order->payments as $payment)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-mono text-indigo-400 font-semibold">{{ $payment->payment_number }}</div>
                                    <div class="text-slate-400 mt-1">Nama Pengirim: <strong>{{ $payment->sender_name }}</strong> ({{ $payment->bank_name }})</div>
                                    <div class="text-slate-500 mt-0.5">Tanggal: {{ $payment->created_at->format('d M Y H:i') }} WIB</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-slate-200 mb-2">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                    @php
                                        $pStatuses = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'approved' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'rejected' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $pColor = $pStatuses[$payment->status] ?? 'bg-slate-800 text-slate-400';
                                    @endphp
                                    <span class="px-2 py-0.5 font-semibold rounded {{ $pColor }}">
                                        {{ strtoupper($payment->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Cost & Actions Sidebar (Right side - 1 col) -->
        <div class="space-y-6">
            <!-- Cost Summary -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Ringkasan Belanja</h2>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal:</span>
                        <span class="text-slate-300 font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Kirim:</span>
                        <span class="text-slate-300 font-medium">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-red-400">
                            <span>Diskon:</span>
                            <span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-slate-800 pt-3">
                        <span class="text-slate-400 font-semibold">Total Tagihan:</span>
                        <span class="text-indigo-400 font-bold text-base">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <span class="text-slate-500 block text-xs mb-2">Status Pembayaran:</span>
                    @php
                        $payStatuses = [
                            'unpaid' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                            'waiting_verification' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                            'partial' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                            'paid' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                        ];
                        $payColor = $payStatuses[$order->payment_status] ?? 'bg-slate-800 text-slate-400';
                    @endphp
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full inline-block {{ $payColor }}">
                        {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>
            </div>

            <!-- Cancel order button -->
            @if($order->status === 'pending' && $order->payment_status === 'unpaid')
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-sm text-red-400 uppercase tracking-wider">Batalkan Pesanan</h2>
                    <p class="text-xs text-slate-500">Anda dapat membatalkan pesanan sebelum melakukan pembayaran transfer bank.</p>
                    
                    <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan sparepart ini?')">
                        @csrf
                        <button type="submit" 
                            class="w-full bg-red-650/10 hover:bg-red-650 border border-red-500 text-red-400 hover:text-slate-950 font-bold py-2 rounded-xl text-xs transition-colors">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const payMethod = document.getElementById('payment_method');
        const bankContainer = document.getElementById('bank_container');
        const bankInput = document.getElementById('bank_name');

        if(payMethod) {
            payMethod.addEventListener('change', function() {
                if(this.value === 'transfer') {
                    bankContainer.classList.remove('hidden');
                    bankInput.setAttribute('required', 'required');
                } else {
                    bankContainer.classList.add('hidden');
                    bankInput.removeAttribute('required');
                    bankInput.value = '';
                }
            });
        }
    });
</script>
@endsection
