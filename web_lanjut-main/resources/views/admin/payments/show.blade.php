@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.payments.index') }}" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 hover:bg-slate-700 transition-colors text-slate-300">
                ←
            </a>
            <div>
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Verifikasi Pembayaran</h1>
                <p class="text-sm text-slate-400 mt-1 font-mono">No Transaksi: {{ $payment->payment_number }}</p>
            </div>
        </div>
        <div>
            @php
                $payStatuses = [
                    'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'uploaded' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'confirmed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'rejected' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $statusClass = $payStatuses[$payment->status] ?? 'bg-slate-850 text-slate-400';
            @endphp
            <span class="px-4 py-1.5 rounded-xl border font-bold text-sm uppercase {{ $statusClass }}">
                {{ $payment->status }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Details & Proof Image (Left 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Payment Info Grid -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md p-6">
                <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4 border-b border-slate-800 pb-3">Informasi Pembayaran</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="space-y-3">
                        <div>
                            <span class="text-slate-500 block text-xs">Pelanggan</span>
                            <span class="text-slate-200 font-semibold">{{ $payment->customer->name }}</span>
                            <span class="text-[11px] text-slate-500 block">{{ $payment->customer->email }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Jumlah Pembayaran</span>
                            <span class="text-indigo-400 font-bold text-lg">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Metode Pembayaran</span>
                            <span class="text-slate-200 font-semibold uppercase">{{ $payment->payment_method }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <span class="text-slate-500 block text-xs">Bank / Nama Pengirim</span>
                            <span class="text-slate-200 font-semibold">{{ $payment->bank_name ?? '-' }}</span>
                            <span class="text-[11px] text-slate-500 block">a.n. {{ $payment->sender_name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Referensi Transaksi</span>
                            <span class="text-slate-200 font-mono font-semibold">{{ $payment->transaction_ref ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-xs">Tanggal Unggah Bukti</span>
                            <span class="text-slate-200 font-semibold">{{ $payment->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-800">
                    <span class="text-slate-500 block text-xs mb-2">Terkait Tagihan Layanan</span>
                    @if($payment->payable_type === \App\Models\Booking::class)
                        <div class="flex justify-between items-center bg-slate-950 p-4 border border-slate-850 rounded-xl">
                            <div>
                                <span class="px-2 py-0.5 text-[9px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded">BOOKING SERVICE</span>
                                <div class="font-bold text-slate-200 mt-1 font-mono">No Booking: {{ $payment->payable->booking_number ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Perangkat: {{ $payment->payable->device_type ?? '-' }}</div>
                            </div>
                            <a href="{{ route('admin.bookings.show', $payment->payable_id) }}" class="text-xs text-indigo-400 font-bold hover:underline">
                                Detail Booking →
                            </a>
                        </div>
                    @else
                        <div class="flex justify-between items-center bg-slate-950 p-4 border border-slate-850 rounded-xl">
                            <div>
                                <span class="px-2 py-0.5 text-[9px] font-bold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 rounded">ORDER SPAREPART</span>
                                <div class="font-bold text-slate-200 mt-1 font-mono">No Order: {{ $payment->payable->order_number ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Metode: {{ $payment->payable->shipping_method ?? '-' }}</div>
                            </div>
                            <a href="{{ route('admin.orders.show', $payment->payable_id) }}" class="text-xs text-indigo-400 font-bold hover:underline">
                                Detail Order →
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Proof of Payment Image -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md p-6 space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Bukti Pembayaran (Transfer)</h2>
                @if($payment->proof_path)
                    <div class="bg-slate-950 p-2 border border-slate-800 rounded-xl flex justify-center overflow-hidden">
                        <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" class="block group relative">
                            <img src="{{ asset('storage/' . $payment->proof_path) }}" alt="Bukti Pembayaran" class="max-w-full max-h-[500px] object-contain rounded-lg hover:opacity-90 transition-opacity">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="bg-slate-900/90 text-slate-200 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-700 shadow">
                                    🔍 Klik untuk memperbesar
                                </span>
                            </div>
                        </a>
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-950 border border-slate-800 border-dashed rounded-xl">
                        <p class="text-slate-500 text-sm">Bukti pembayaran belum diunggah.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Verification Actions (Right 1 col) -->
        <div class="space-y-6">
            @if($payment->status === 'pending' || $payment->status === 'uploaded')
                <!-- Verification Form -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h3 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Verifikasi</h3>
                    <p class="text-xs text-slate-400">Pastikan jumlah transfer dan nama pengirim di bukti transfer sudah sesuai dengan nominal tagihan.</p>
                    
                    <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl text-sm transition-colors shadow-lg shadow-emerald-600/10">
                            ✓ Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>

                <!-- Reject Form -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h3 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Tolak Pembayaran</h3>
                    <p class="text-xs text-slate-400">Jika bukti transfer tidak valid, buram, atau nominal tidak sesuai, tolak pembayaran beserta alasannya.</p>
                    
                    <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="reject_reason" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alasan Penolakan</label>
                            <textarea name="reject_reason" id="reject_reason" rows="3" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-red-500 rounded-xl px-4 py-2 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                                placeholder="Bukti tidak terbaca / nominal kurang..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-500 text-white font-bold py-2.5 rounded-xl text-sm transition-colors">
                            ✕ Tolak Pembayaran
                        </button>
                    </form>
                </div>
            @else
                <!-- Verified State Details -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h3 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Status Verifikasi</h3>
                    
                    <div class="space-y-3 text-sm">
                        @if($payment->status === 'confirmed')
                            <div class="p-3 bg-emerald-950/20 border border-emerald-500/20 rounded-xl text-emerald-400 font-semibold text-center text-xs">
                                Pembayaran Terverifikasi & Lunas
                            </div>
                            <div>
                                <span class="text-slate-500 block text-xs">Dikonfirmasi oleh</span>
                                <span class="text-slate-200 font-semibold">{{ $payment->confirmer->name ?? 'Sistem' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-xs">Tanggal Konfirmasi</span>
                                <span class="text-slate-200 font-semibold">{{ $payment->confirmed_at ? $payment->confirmed_at->format('d M Y, H:i') : '-' }} WIB</span>
                            </div>
                        @elseif($payment->status === 'rejected')
                            <div class="p-3 bg-red-950/20 border border-red-500/20 rounded-xl text-red-400 font-semibold text-center text-xs">
                                Pembayaran Ditolak
                            </div>
                            <div>
                                <span class="text-slate-500 block text-xs">Alasan Penolakan</span>
                                <span class="text-slate-200 font-semibold text-red-300 italic">"{{ $payment->reject_reason }}"</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-xs font-semibold">Tanggal Keputusan</span>
                                <span class="text-slate-200 font-semibold">{{ $payment->updated_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
