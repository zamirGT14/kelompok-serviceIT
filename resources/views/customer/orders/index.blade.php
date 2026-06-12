@extends('layouts.customer')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Pesanan Sparepart Saya</h1>
        <p class="text-sm text-slate-400 mt-1">Riwayat transaksi dan pembelian suku cadang perangkat Anda</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($orders->isEmpty())
            <div class="text-center py-20 bg-slate-900">
                <p class="text-slate-500 text-sm">Anda belum pernah memesan sparepart.</p>
                <a href="{{ route('products') }}" class="text-xs text-indigo-400 font-semibold hover:underline mt-2 inline-block">Belanja Sparepart Sekarang</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Order</th>
                            <th class="px-6 py-4">Barang</th>
                            <th class="px-6 py-4">Total Harga</th>
                            <th class="px-6 py-4">Status Order</th>
                            <th class="px-6 py-4">Pembayaran</th>
                            <th class="px-6 py-4">Tanggal Pembelian</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($orders as $order)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-indigo-400">{{ $order->order_number }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-200 font-medium text-xs">
                                        @foreach($order->items as $item)
                                            <div>{{ $item->product_name }} (x{{ $item->quantity }})</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-200">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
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
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $payStatuses = [
                                            'unpaid' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                            'waiting_verification' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'partial' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'paid' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                        ];
                                        $payColor = $payStatuses[$order->payment_status] ?? 'bg-slate-800 text-slate-400';
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $payColor }}">
                                        {{ strtoupper($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('customer.orders.show', $order->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
