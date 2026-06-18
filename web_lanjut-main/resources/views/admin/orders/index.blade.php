@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Kelola Pesanan Sparepart</h1>
        <p class="text-sm text-slate-400 mt-1">Pantau pesanan pembelian sparepart komputer/laptop dari pelanggan</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filters -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-md">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="No Order, Nama Pelanggan...">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Pesanan</label>
                <select name="status" id="status"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <label for="payment_status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Pembayaran</label>
                <select name="payment_status" id="payment_status"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                    <option value="">Semua Pembayaran</option>
                    <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="waiting_verification" {{ request('payment_status') === 'waiting_verification' ? 'selected' : '' }}>Waiting Verification</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-sm transition-colors border border-slate-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($orders->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan data pesanan sparepart.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Order</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Item Sparepart</th>
                            <th class="px-6 py-4">Total Tagihan</th>
                            <th class="px-6 py-4">Status Pesanan</th>
                            <th class="px-6 py-4">Pembayaran</th>
                            <th class="px-6 py-4">Tanggal Order</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($orders as $order)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-200">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-200">{{ $order->customer->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $order->customer->email }}</div>
                                </td>
                                <td class="px-6 py-4 max-w-xs">
                                    <div class="space-y-1">
                                        @foreach($order->items as $item)
                                            <div class="text-xs truncate">
                                                <span class="font-semibold text-slate-400">{{ $item->quantity }}x</span> {{ $item->product_name }}
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-200">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $orderStatuses = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'paid' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'processing' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'shipped' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                                            'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $statusClass = $orderStatuses[$order->status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full border {{ $statusClass }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $paymentStatuses = [
                                            'unpaid' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                            'uploaded' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'waiting_verification' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'paid' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'failed' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $payClass = $paymentStatuses[$order->payment_status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full border {{ $payClass }}">
                                        {{ str_replace('_', ' ', strtoupper($order->payment_status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Detail / Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
