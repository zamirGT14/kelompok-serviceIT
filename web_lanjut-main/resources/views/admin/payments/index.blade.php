@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Kelola Pembayaran</h1>
        <p class="text-sm text-slate-400 mt-1">Verifikasi bukti transfer pembayaran dari booking service dan pembelian sparepart</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filters -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-md">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="No Pembayaran, Pengirim, Pelanggan...">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Verifikasi</label>
                <select name="status" id="status"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="uploaded" {{ request('status') === 'uploaded' ? 'selected' : '' }}>Uploaded (Menunggu Verifikasi)</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed (Lunas)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.payments.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-sm transition-colors border border-slate-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Payments Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($payments->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan data pembayaran.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Pembayaran</th>
                            <th class="px-6 py-4">Tipe Layanan</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Jumlah Transfer</th>
                            <th class="px-6 py-4">Metode & Bank</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal Diunggah</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($payments as $payment)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-200">
                                    {{ $payment->payment_number }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($payment->payable_type === \App\Models\Booking::class)
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded">
                                            Booking Service
                                        </span>
                                        <div class="text-[10px] text-slate-500 font-mono mt-1">#{{ $payment->payable->booking_number ?? '-' }}</div>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 rounded">
                                            Order Sparepart
                                        </span>
                                        <div class="text-[10px] text-slate-500 font-mono mt-1">#{{ $payment->payable->order_number ?? '-' }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-200">{{ $payment->customer->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $payment->customer->email }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-200">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-semibold text-slate-300 uppercase">{{ $payment->payment_method }}</div>
                                    <div class="text-slate-500 font-semibold">{{ $payment->bank_name ?? '-' }} (a.n. {{ $payment->sender_name ?? '-' }})</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $payStatuses = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'uploaded' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'confirmed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'rejected' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $statusClass = $payStatuses[$payment->status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full border {{ $statusClass }}">
                                        {{ strtoupper($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $payment->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Verifikasi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
