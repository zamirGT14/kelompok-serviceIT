@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Kelola Booking</h1>
                <span class="font-mono text-xs bg-slate-950 px-2.5 py-1 rounded-lg border border-slate-800 text-indigo-400 font-semibold">{{ $booking->booking_number }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Diajukan pada {{ $booking->created_at->format('d M Y H:i') }} WIB</p>
        </div>
        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'diagnosing' => 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
                    'repairing' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                    'testing' => 'bg-teal-500/10 text-teal-400 border border-teal-500/20',
                    'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details (Left side - 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer & Device Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Customer & Perangkat</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Data Customer</h3>
                        <div>
                            <span class="text-slate-400 font-bold block">{{ $booking->customer->name ?? '-' }}</span>
                            <span class="text-xs text-slate-500 block">{{ $booking->customer->email ?? '' }}</span>
                            <span class="text-xs text-slate-500 block">{{ $booking->customer->phone ?? '' }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Perangkat</h3>
                        <div>
                            <span class="text-slate-200 font-semibold block">{{ $booking->device_type }}</span>
                            <span class="text-xs text-slate-400 block">Brand: {{ $booking->device_brand }}</span>
                            <span class="text-xs text-slate-400 block">Model: {{ $booking->device_model ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori & Layanan</h3>
                        <div>
                            <span class="text-slate-200 font-semibold block">{{ $booking->category->name }}</span>
                            <span class="text-xs text-slate-400 block mt-0.5">{{ $booking->services_list }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm border-t border-slate-800 pt-4">
                    <div>
                        <span class="text-slate-500 block text-xs">Tipe Kunjungan</span>
                        <span class="text-slate-200 font-semibold block mt-0.5">{{ $booking->location_type === 'on_site' ? 'Panggil ke Rumah (Home Service)' : 'Bawa ke Toko (Onsite)' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Jadwal Perbaikan</span>
                        <span class="text-slate-200 font-semibold block mt-0.5">{{ date('d M Y', strtotime($booking->scheduled_date)) }} ({{ $booking->scheduled_time }})</span>
                    </div>
                </div>

                @if($booking->location_type === 'on_site')
                    <div>
                        <span class="text-slate-500 block text-xs">Alamat Customer</span>
                        <span class="text-slate-200 block text-sm font-semibold mt-0.5">{{ $booking->service_address }}, Kel. {{ $booking->village }}, Kec. {{ $booking->district }}, Samarinda</span>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-800">
                    <span class="text-slate-500 block text-xs mb-1">Deskripsi Kerusakan</span>
                    <p class="text-slate-300 text-sm bg-slate-950 border border-slate-850 rounded-xl p-4 whitespace-pre-line leading-relaxed">{{ $booking->problem_description }}</p>
                </div>
            </div>

            <!-- Technician Details & Diagnosis -->
            @if($booking->diagnosis)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Hasil Diagnosa & Solusi</h2>
                    <div>
                        <span class="text-slate-500 block text-xs">Hasil Diagnosa</span>
                        <p class="text-slate-200 text-sm mt-1 bg-slate-950 border border-slate-850 rounded-xl p-4 leading-relaxed">{{ $booking->diagnosis }}</p>
                    </div>

                    @if($booking->solution_applied)
                        <div>
                            <span class="text-slate-500 block text-xs">Solusi yang Diterapkan</span>
                            <p class="text-emerald-400 text-sm mt-1 bg-slate-950 border border-slate-850 rounded-xl p-4 leading-relaxed font-medium">{{ $booking->solution_applied }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Status Logs / Activity Timeline -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Riwayat Log Status</h2>
                
                @if($booking->statusLogs->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada riwayat aktivitas.</p>
                @else
                    <div class="relative border-l border-slate-800 ml-3 pl-4 space-y-6">
                        @foreach($booking->statusLogs as $log)
                            <div class="relative">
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
                                        Changer: {{ $log->changer->name ?? 'System' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Actions (Right side - 1 col) -->
        <div class="space-y-6">
            <!-- Assign Technician -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Tugaskan Teknisi</h2>
                
                @if($booking->technician)
                    <div class="bg-slate-950 rounded-xl p-4 border border-slate-850 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-sm">
                            {{ substr($booking->technician->name, 0, 2) }}
                        </div>
                        <div>
                            <span class="text-slate-200 font-semibold block text-sm">{{ $booking->technician->name }}</span>
                            <span class="text-xs text-slate-500 block">Status: {{ $booking->technician->technicianProfile->status ?? '-' }}</span>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.bookings.assign', $booking->id) }}" method="POST" class="space-y-3 pt-2">
                    @csrf
                    <label for="technician_id" class="block text-xs font-semibold text-slate-400">Pilih Teknisi Baru</label>
                    <select name="technician_id" id="technician_id" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2.5 text-xs text-slate-100 outline-none">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($technicians as $tech)
                            <option value="{{ $tech->id }}" {{ $booking->technician_id === $tech->id ? 'selected' : '' }}>
                                {{ $tech->name }} ({{ $tech->technicianProfile->status ?? '-' }})
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" 
                        class="w-full bg-indigo-500 hover:bg-indigo-600 text-slate-950 font-bold py-2.5 rounded-xl text-xs shadow-md transition-colors">
                        Tugaskan Teknisi
                    </button>
                </form>
            </div>

            <!-- Status Info (Read-Only) — Admin hanya melihat status dari teknisi -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Status Perbaikan</h2>

                <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Status Saat Ini:</span>
                        @php
                            $sc = [
                                'pending'     => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                'confirmed'   => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                'diagnosing'  => 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
                                'repairing'   => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                                'testing'     => 'bg-teal-500/10 text-teal-400 border border-teal-500/20',
                                'completed'   => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                'cancelled'   => 'bg-red-500/10 text-red-400 border border-red-500/20',
                            ];
                            $sc2 = $sc[$booking->status] ?? 'bg-slate-800 text-slate-400';
                        @endphp
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $sc2 }}">
                            {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </div>

                    @php $lastLog = $booking->statusLogs->last(); @endphp
                    @if($lastLog)
                        <div class="text-xs text-slate-500 border-t border-slate-800 pt-3">
                            <span class="block">Terakhir diperbarui oleh:</span>
                            <span class="text-slate-300 font-semibold">{{ $lastLog->changer->name ?? 'System' }}</span>
                            <span class="block text-slate-500 mt-0.5">{{ $lastLog->created_at->format('d M Y H:i') }} WIB</span>
                            @if($lastLog->notes)
                                <span class="block italic text-slate-400 mt-1">"{{ $lastLog->notes }}"</span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="bg-indigo-500/5 border border-indigo-500/20 rounded-xl p-3 text-xs text-indigo-300">
                    ℹ️ Status perbaikan hanya dapat diperbarui oleh <strong>teknisi</strong> yang ditugaskan.
                    Admin dapat melihat log perubahan status di bawah.
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Kelola Rincian Biaya</h2>
                
                <form action="{{ route('admin.bookings.update-cost', $booking->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="service_cost" class="block text-xs font-semibold text-slate-400 mb-1.5">Biaya Service</label>
                            <input type="number" name="service_cost" id="service_cost" value="{{ $booking->service_cost ?? 0 }}" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                        </div>

                        <div>
                            <label for="parts_cost" class="block text-xs font-semibold text-slate-400 mb-1.5">Biaya Sparepart</label>
                            <input type="number" name="parts_cost" id="parts_cost" value="{{ $booking->parts_cost ?? 0 }}" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="payment_status" class="block text-xs font-semibold text-slate-400 mb-1.5">Status Pembayaran</label>
                        <select name="payment_status" id="payment_status" required
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2.5 text-xs text-slate-100 outline-none">
                            <option value="unpaid" {{ $booking->payment_status === 'unpaid' ? 'selected' : '' }}>UNPAID</option>
                            <option value="waiting_verification" {{ $booking->payment_status === 'waiting_verification' ? 'selected' : '' }}>WAITING VERIFICATION</option>
                            <option value="partial" {{ $booking->payment_status === 'partial' ? 'selected' : '' }}>PARTIAL</option>
                            <option value="paid" {{ $booking->payment_status === 'paid' ? 'selected' : '' }}>PAID</option>
                        </select>
                    </div>

                    <div class="bg-slate-950 border border-slate-850 rounded-xl p-3 flex justify-between items-center text-xs">
                        <span class="text-slate-400">Total Biaya:</span>
                        <strong class="text-indigo-400 text-sm">Rp {{ number_format($booking->total_cost ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" 
                        class="w-full bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold py-2.5 rounded-xl text-xs shadow-md transition-colors">
                        Simpan Biaya & Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
