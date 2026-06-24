@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Detail Booking</h1>
                <span class="font-mono text-xs bg-slate-950 px-2.5 py-1 rounded-lg border border-slate-800 text-indigo-400 font-semibold">{{ $booking->booking_number }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $booking->created_at->format('d M Y H:i') }} WIB</p>
        </div>
        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending'    => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'confirmed'  => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'assigned'   => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'diagnosing' => 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
                    'repairing'  => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                    'testing'    => 'bg-teal-500/10 text-teal-400 border border-teal-500/20',
                    'completed'  => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'cancelled'  => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $color = $statusColors[$booking->status] ?? 'bg-slate-500/10 text-slate-400';
            @endphp
            <span class="px-3 py-1.5 text-xs font-semibold rounded-full {{ $color }}">
                STATUS: {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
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

    <!-- Visual Progress Tracker -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-sm text-slate-300 uppercase tracking-wider mb-6">Status Perbaikan</h2>
        
        <div class="relative flex flex-col md:flex-row justify-between items-center gap-6 md:gap-2">
            <!-- Background Line -->
            <div class="absolute left-1/2 md:left-0 top-0 md:top-5 w-0.5 md:w-full h-full md:h-0.5 bg-slate-800 -translate-x-1/2 md:translate-x-0 z-0"></div>

            @php
                $steps = [
                    ['key' => 'pending',   'label' => 'Diajukan', 'desc' => 'Menunggu verifikasi'],
                    ['key' => 'confirmed', 'label' => 'Diterima',  'desc' => 'Booking dikonfirmasi'],
                    ['key' => 'in_progress','label' => 'Proses',  'desc' => 'Sedang diperbaiki'],
                    ['key' => 'completed', 'label' => 'Selesai',  'desc' => 'Siap diambil / dikirim'],
                ];

                $statusMap = [
                    'pending'      => 0,
                    'confirmed'    => 1,
                    'assigned'     => 2,
                    'in_progress'  => 2,
                    'diagnosing'   => 2,
                    'repairing'    => 2,
                    'testing'      => 2,
                    'completed'    => 3,
                    'cancelled'    => -1,
                ];
                $activeIndex = $statusMap[$booking->status] ?? 0;
            @endphp

            @foreach($steps as $index => $step)
                @php
                    $isCompleted = $activeIndex >= $index && $activeIndex !== -1;
                    $isCurrent   = $activeIndex === $index;
                    
                    $dotColor  = $isCompleted ? ($isCurrent ? 'bg-indigo-500 ring-4 ring-indigo-500/30' : 'bg-emerald-500') : 'bg-slate-950 border-2 border-slate-800 text-slate-500';
                    $textColor = $isCompleted ? 'text-slate-100' : 'text-slate-500';
                @endphp
                <div class="relative z-10 flex flex-col items-center text-center max-w-[150px] flex-grow">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-slate-950 shadow {{ $dotColor }}">
                        @if($isCompleted && !$isCurrent)
                            ✓
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    <div class="mt-3 font-semibold text-xs {{ $textColor }}">{{ $step['label'] }}</div>
                    <div class="text-[10px] text-slate-500 mt-1 hidden md:block">{{ $step['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Details (Left side - 2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <!-- Device Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Perangkat &amp; Kendala</h2>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Jenis Perangkat</span>
                        <span class="text-slate-200 font-semibold">{{ $booking->device_type }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Merk / Seri</span>
                        <span class="text-slate-200 font-semibold">{{ $booking->device_brand }} {{ $booking->device_model ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Tipe Kunjungan</span>
                        <span class="text-slate-200 font-semibold">{{ $booking->location_type === 'on_site' ? 'Panggil ke Rumah' : 'Bawa ke Toko' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Jadwal Perbaikan</span>
                        <span class="text-slate-200 font-semibold">{{ date('d M Y', strtotime($booking->scheduled_date)) }} ({{ $booking->scheduled_time }})</span>
                    </div>
                </div>

                @if($booking->location_type === 'on_site')
                    <div class="pt-2">
                        <span class="text-slate-500 block text-xs">Alamat Kunjungan</span>
                        <span class="text-slate-200 text-sm font-medium">{{ $booking->service_address }}, Kel. {{ $booking->village }}, Kec. {{ $booking->district }}, Samarinda</span>
                    </div>
                @endif

                <div class="pt-2">
                    <span class="text-slate-500 block text-xs">Deskripsi Kerusakan</span>
                    <p class="text-slate-300 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed whitespace-pre-line">{{ $booking->problem_description }}</p>
                </div>
            </div>

            <!-- Diagnosis & Solution -->
            @if($booking->diagnosis)
                <div class="bg-slate-900 border border-slate-850 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Hasil Diagnosa Teknisi</h2>
                    <div>
                        <span class="text-slate-500 block text-xs">Deskripsi Diagnosa</span>
                        <p class="text-slate-200 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed">{{ $booking->diagnosis }}</p>
                    </div>

                    @if($booking->solution_applied)
                        <div>
                            <span class="text-slate-500 block text-xs">Solusi yang Diterapkan</span>
                            <p class="text-emerald-400 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed">{{ $booking->solution_applied }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- ===== UPLOAD BUKTI PEMBAYARAN (Full Service) ===== -->
            @if(in_array($booking->status, ['diagnosing', 'repairing', 'testing', 'completed']) && $booking->payment_status === 'unpaid' && $booking->total_cost > 0)
                <div class="bg-slate-900 border border-indigo-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-indigo-400 border-b border-slate-800 pb-3">💳 Pembayaran Biaya Service</h2>

                    <!-- Info rekening -->
                    <div class="bg-slate-950 rounded-xl p-4 border border-slate-800 space-y-2 text-xs text-slate-400 leading-relaxed">
                        <p class="font-bold text-slate-300">💵 Rekening Pembayaran:</p>
                        <p>Bank BCA &mdash; <strong>1234567890</strong> a.n. PT ITSMS Service</p>
                        <p>Bank Mandiri &mdash; <strong>0987654321</strong> a.n. PT ITSMS Service</p>
                    </div>

                    <form action="{{ route('customer.bookings.payment-proof', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Pilihan jenis pembayaran -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-2">Jenis Pembayaran</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label id="lbl-full" class="flex items-center gap-3 bg-slate-950 border-2 border-indigo-500 rounded-xl p-3 cursor-pointer transition-all">
                                    <input type="radio" name="payment_type" value="full" checked class="accent-indigo-500" id="pay-full" onchange="handlePayType()">
                                    <div>
                                        <div class="text-xs font-bold text-indigo-300">Bayar Penuh</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Rp {{ number_format($booking->total_cost ?? 0, 0, ',', '.') }}</div>
                                    </div>
                                </label>
                                @if(($booking->diagnosis_fee ?? 0) > 0)
                                <label id="lbl-diag" class="flex items-center gap-3 bg-slate-950 border-2 border-slate-700 rounded-xl p-3 cursor-pointer transition-all">
                                    <input type="radio" name="payment_type" value="diagnosis_only" class="accent-cyan-500" id="pay-diag" onchange="handlePayType()">
                                    <div>
                                        <div class="text-xs font-bold text-cyan-300">Hanya Biaya Diagnosa</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Rp {{ number_format($booking->diagnosis_fee ?? 0, 0, ',', '.') }}</div>
                                    </div>
                                </label>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="payment_method_booking" class="block text-xs font-semibold text-slate-400 mb-2">Metode Pembayaran</label>
                                <select name="payment_method" id="payment_method_booking" required
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                    onchange="toggleBankFieldBooking()">
                                    <option value="transfer">Bank Transfer</option>
                                    <option value="qris">QRIS / E-Wallet</option>
                                    <option value="cash">Cash Langsung</option>
                                </select>
                            </div>

                            <div id="bank_container_booking">
                                <label for="bank_name_booking" class="block text-xs font-semibold text-slate-400 mb-2">Nama Bank / Wallet</label>
                                <input type="text" name="bank_name" id="bank_name_booking"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                    placeholder="Contoh: BCA, Mandiri, GoPay">
                            </div>
                        </div>

                        <div>
                            <label for="sender_name_booking" class="block text-xs font-semibold text-slate-400 mb-2">Nama Pengirim Rekening / Wallet</label>
                            <input type="text" name="sender_name" id="sender_name_booking" required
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

            <!-- Riwayat Pembayaran -->
            @if(isset($booking->payments) && $booking->payments->isNotEmpty())
                <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-slate-950 border-b border-slate-800">
                        <h2 class="font-outfit font-bold text-slate-200 text-sm">Riwayat Pembayaran</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @foreach($booking->payments as $payment)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-mono text-indigo-400 font-semibold">{{ $payment->payment_number }}</div>
                                    <div class="text-slate-400 mt-1">Pengirim: <strong>{{ $payment->sender_name }}</strong>{{ $payment->bank_name ? ' (' . $payment->bank_name . ')' : '' }}</div>
                                    <div class="text-slate-500 mt-0.5">{{ $payment->created_at->format('d M Y H:i') }} WIB</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-slate-200 mb-2">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                    @php
                                        $pStatuses = [
                                            'pending'  => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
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

            <!-- Status Logs / Activity History -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3 mb-4">Riwayat Aktivitas</h2>
                
                @if($booking->statusLogs->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada log riwayat status perbaikan.</p>
                @else
                    <div class="relative border-l border-slate-800 ml-3 pl-4 space-y-6">
                        @foreach($booking->statusLogs as $log)
                            <div class="relative">
                                <!-- Bullet -->
                                <div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-slate-800 border-2 border-slate-950 ring-4 ring-slate-900"></div>
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <span class="text-xs text-slate-500 block">{{ $log->created_at->format('d M Y H:i') }} WIB</span>
                                        <span class="text-sm font-semibold text-slate-200 mt-1 block">
                                            Status berubah ke <span class="text-indigo-400">{{ strtoupper(str_replace('_', ' ', $log->to_status)) }}</span>
                                        </span>
                                        @if($log->notes)
                                            <span class="text-xs text-slate-400 italic mt-1 block">"{{ $log->notes }}"</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-500 bg-slate-950 px-2 py-0.5 rounded border border-slate-800">
                                        Oleh: {{ $log->changer->name ?? 'System' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Sidebar (Right side - 1 col) -->
        <div class="space-y-6">
            <!-- Cost & Payment -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Rincian Biaya</h2>
                
                <div class="space-y-3 text-sm">
                    @if(($booking->diagnosis_fee ?? 0) > 0)
                    <div class="flex justify-between">
                        <span class="text-cyan-400/80">Biaya Diagnosa:</span>
                        <span class="text-cyan-300 font-semibold">Rp {{ number_format($booking->diagnosis_fee ?? 0, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Service:</span>
                        <span class="text-slate-300 font-medium">Rp {{ number_format($booking->service_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Sparepart:</span>
                        <span class="text-slate-300 font-medium">Rp {{ number_format($booking->parts_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-800 pt-3">
                        <span class="text-slate-400 font-semibold">Total Biaya:</span>
                        <span class="text-indigo-400 font-bold text-base">Rp {{ number_format($booking->total_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <span class="text-slate-500 block text-xs mb-2">Status Pembayaran:</span>
                    @php
                        $payColors = [
                            'unpaid'               => 'bg-red-500/10 text-red-400 border border-red-500/20',
                            'waiting_verification' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                            'partial'              => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                            'paid'                 => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                        ];
                        $payColor = $payColors[$booking->payment_status] ?? 'bg-slate-500/10 text-slate-400';
                    @endphp
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $payColor }}">
                        {{ strtoupper(str_replace('_', ' ', $booking->payment_status)) }}
                    </span>
                </div>
            </div>

            <!-- Assigned Technician -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Teknisi Penanggungjawab</h2>
                
                @if($booking->technician)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400">
                            {{ substr($booking->technician->name, 0, 2) }}
                        </div>
                        <div>
                            <span class="text-slate-200 font-semibold block text-sm">{{ $booking->technician->name }}</span>
                            <span class="text-xs text-slate-500 block">{{ $booking->technician->phone ?? 'Tidak ada nomor telepon' }}</span>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-sm text-slate-500">
                        <span>Menunggu penugasan teknisi dari admin.</span>
                    </div>
                @endif
            </div>

            <!-- ===== CANCEL SECTION ===== -->

            {{-- Pembatalan langsung (sebelum diagnosa) --}}
            @if(in_array($booking->status, ['pending', 'confirmed']))
                <div class="bg-slate-900 border border-red-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-sm text-red-400 uppercase tracking-wider">Batalkan Booking</h2>
                    <p class="text-xs text-slate-500">Pembatalan dapat dilakukan gratis selama booking masih pending atau terkonfirmasi.</p>
                    
                    <form action="{{ route('customer.bookings.cancel', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan booking ini?')">
                        @csrf
                        <div class="space-y-3">
                            <input type="text" name="cancelled_reason" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-red-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Alasan pembatalan...">
                            <button type="submit"
                                class="w-full bg-red-650/10 hover:bg-red-650 border border-red-500 text-red-400 hover:text-slate-950 font-bold py-2 rounded-xl text-xs transition-colors">
                                Batalkan Booking
                            </button>
                        </div>
                    </form>
                </div>

            {{-- Pembatalan dengan biaya diagnosa (setelah teknisi diagnosa) --}}
            @elseif($booking->status === 'diagnosing' && $booking->payment_status === 'unpaid')
                <div class="bg-slate-900 border border-orange-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-sm text-orange-400 uppercase tracking-wider">⚠ Batalkan Booking</h2>

                    <div class="bg-orange-500/5 border border-orange-500/20 rounded-xl p-4 text-xs text-orange-300 space-y-1 leading-relaxed">
                        <p class="font-bold">Perhatian!</p>
                        <p>Booking sudah memasuki tahap <strong>diagnosa</strong>. Jika Anda membatalkan, Anda tetap wajib membayar <strong>biaya diagnosa</strong> sebesar:</p>
                        <p class="text-lg font-extrabold text-cyan-400 mt-2">Rp {{ number_format($booking->diagnosis_fee ?? 0, 0, ',', '.') }}</p>
                    </div>

                    <!-- Info rekening -->
                    <div class="bg-slate-950 rounded-xl p-3 border border-slate-800 text-xs text-slate-400">
                        <p class="font-bold text-slate-300 mb-1">💵 Transfer ke:</p>
                        <p>BCA &mdash; <strong>1234567890</strong> / Mandiri &mdash; <strong>0987654321</strong></p>
                        <p class="mt-0.5">a.n. PT ITSMS Service</p>
                    </div>

                    <form action="{{ route('customer.bookings.cancel-with-fee', $booking->id) }}" method="POST" enctype="multipart/form-data"
                        onsubmit="return confirm('Anda akan membatalkan booking dan perlu membayar biaya diagnosa. Lanjutkan?')"
                        class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Alasan Pembatalan</label>
                            <input type="text" name="cancelled_reason"
                                class="w-full bg-slate-950 border border-slate-800 focus:border-orange-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Alasan pembatalan...">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Metode Pembayaran</label>
                            <select name="payment_method" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-orange-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                onchange="toggleBankCancel(this)">
                                <option value="transfer">Bank Transfer</option>
                                <option value="qris">QRIS / E-Wallet</option>
                                <option value="cash">Cash Langsung</option>
                            </select>
                        </div>
                        <div id="bank_cancel_container">
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Bank / Wallet</label>
                            <input type="text" name="bank_name" id="bank_cancel_name"
                                class="w-full bg-slate-950 border border-slate-800 focus:border-orange-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Contoh: BCA, GoPay">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Nama Pengirim</label>
                            <input type="text" name="sender_name" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-orange-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Nama sesuai rekening pengirim">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Bukti Pembayaran Diagnosa</label>
                            <input type="file" name="proof_photo" accept="image/*" required
                                class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                        </div>
                        <button type="submit"
                            class="w-full bg-orange-500/10 hover:bg-orange-500 border border-orange-500 text-orange-400 hover:text-slate-950 font-bold py-2.5 rounded-xl text-xs transition-all">
                            Batalkan &amp; Kirim Bukti Bayar Diagnosa
                        </button>
                    </form>
                </div>
            @endif

            <!-- Review Submission Form -->
            @if($booking->status === 'completed')
                @if($booking->review)
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-3">
                        <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Review Anda</h2>
                        <div class="flex items-center text-amber-400 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $booking->review->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <p class="text-xs text-slate-400 italic">"{{ $booking->review->comment }}"</p>
                    </div>
                @else
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                        <h2 class="font-outfit font-bold text-lg text-indigo-400 border-b border-slate-800 pb-3">Tulis Review Service</h2>
                        
                        <form action="{{ route('customer.bookings.review', $booking->id) }}" method="POST">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label for="rating" class="block text-xs font-semibold text-slate-400 mb-2">Rating</label>
                                    <select name="rating" id="rating" required
                                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                        <option value="5">Sangat Puas (★ 5)</option>
                                        <option value="4">Puas (★ 4)</option>
                                        <option value="3">Cukup (★ 3)</option>
                                        <option value="2">Kurang Puas (★ 2)</option>
                                        <option value="1">Kecewa (★ 1)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="comment" class="block text-xs font-semibold text-slate-400 mb-2">Ulasan</label>
                                    <textarea name="comment" id="comment" rows="3"
                                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                        placeholder="Berikan komentar perbaikan perangkat Anda..."></textarea>
                                </div>
                                <button type="submit"
                                    class="w-full bg-indigo-500 hover:bg-indigo-600 text-slate-950 font-bold py-2 rounded-xl text-xs shadow-md transition-colors">
                                    Kirim Review
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Toggle bank field untuk form pembayaran service
        window.toggleBankFieldBooking = function() {
            const method = document.getElementById('payment_method_booking');
            const container = document.getElementById('bank_container_booking');
            const bankInput = document.getElementById('bank_name_booking');
            if (!method) return;
            if (method.value === 'transfer') {
                container.classList.remove('hidden');
                bankInput.setAttribute('required', 'required');
            } else {
                container.classList.add('hidden');
                bankInput.removeAttribute('required');
                bankInput.value = '';
            }
        };

        // Toggle label radio pembayaran
        window.handlePayType = function() {
            const lblFull = document.getElementById('lbl-full');
            const lblDiag = document.getElementById('lbl-diag');
            const payFull = document.getElementById('pay-full');
            const payDiag = document.getElementById('pay-diag');
            if (!lblFull) return;
            if (payFull && payFull.checked) {
                lblFull.classList.add('border-indigo-500');
                lblFull.classList.remove('border-slate-700');
                if (lblDiag) { lblDiag.classList.add('border-slate-700'); lblDiag.classList.remove('border-cyan-500'); }
            } else {
                if (lblDiag) { lblDiag.classList.add('border-cyan-500'); lblDiag.classList.remove('border-slate-700'); }
                lblFull.classList.add('border-slate-700');
                lblFull.classList.remove('border-indigo-500');
            }
        };

        // Toggle bank field untuk form pembatalan dengan diagnosa fee
        window.toggleBankCancel = function(sel) {
            const container = document.getElementById('bank_cancel_container');
            const bankInput = document.getElementById('bank_cancel_name');
            if (!container) return;
            if (sel.value === 'transfer') {
                container.classList.remove('hidden');
                bankInput.setAttribute('required', 'required');
            } else {
                container.classList.add('hidden');
                bankInput.removeAttribute('required');
                bankInput.value = '';
            }
        };
    });
</script>
@endsection
