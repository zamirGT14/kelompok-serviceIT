@extends('layouts.technician')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Detail Tugas Perbaikan</h1>
                <span class="font-mono text-xs bg-slate-950 px-2.5 py-1 rounded-lg border border-slate-800 text-emerald-400 font-semibold">{{ $job->booking_number }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Diajukan pada {{ $job->created_at->format('d M Y H:i') }} WIB</p>
        </div>
        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending'     => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'confirmed'   => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'assigned'    => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                    'diagnosing'  => 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
                    'repairing'   => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                    'testing'     => 'bg-teal-500/10 text-teal-400 border border-teal-500/20',
                    'completed'   => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'cancelled'   => 'bg-red-500/10 text-red-400 border border-red-500/20',
                ];
                $color = $statusColors[$job->status] ?? 'bg-slate-500/10 text-slate-400';
            @endphp
            <span class="px-3 py-1.5 text-xs font-semibold rounded-full {{ $color }}">
                STATUS: {{ strtoupper(str_replace('_', ' ', $job->status)) }}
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
            <!-- Customer & Device Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Customer &amp; Perangkat</h2>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Customer</span>
                        <span class="text-slate-200 font-semibold">{{ $job->customer->name ?? '-' }}</span>
                        <span class="text-xs text-slate-400 block mt-0.5">{{ $job->customer->phone ?? '' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Perangkat / Seri</span>
                        <span class="text-slate-200 font-semibold">{{ $job->device_type }}</span>
                        <span class="text-xs text-slate-400 block mt-0.5">{{ $job->device_brand }} {{ $job->device_model }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Kategori & Layanan</span>
                        <span class="text-slate-200 font-semibold">{{ $job->category->name }}</span>
                        <span class="text-xs text-slate-400 block mt-0.5">{{ $job->services_list }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Tipe Kunjungan</span>
                        <span class="text-slate-200 font-semibold">{{ $job->location_type === 'on_site' ? 'Panggil ke Rumah' : 'Bawa ke Toko' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Jadwal Rencana</span>
                        <span class="text-slate-200 font-semibold">{{ date('d M Y', strtotime($job->scheduled_date)) }} ({{ $job->scheduled_time }})</span>
                    </div>
                </div>

                @if($job->location_type === 'on_site')
                    <div class="pt-2 border-t border-slate-800">
                        <span class="text-slate-500 block text-xs">Alamat Kunjungan Customer</span>
                        <span class="text-slate-200 text-sm font-semibold mt-0.5 block">{{ $job->service_address }}, Kel. {{ $job->village }}, Kec. {{ $job->district }}, Samarinda</span>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-800">
                    <span class="text-slate-500 block text-xs">Deskripsi Kerusakan Customer</span>
                    <p class="text-slate-300 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed whitespace-pre-line">{{ $job->problem_description }}</p>
                </div>
            </div>

            <!-- Internal Diagnosis & Solution logs -->
            @if($job->diagnosis)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Hasil Diagnosa &amp; Rencana Perbaikan</h2>
                    <div>
                        <span class="text-slate-500 block text-xs">Diagnosa Terakhir</span>
                        <p class="text-slate-200 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed">{{ $job->diagnosis }}</p>
                    </div>

                    @if($job->solution_applied)
                        <div>
                            <span class="text-slate-500 block text-xs">Solusi yang Diterapkan</span>
                            <p class="text-emerald-400 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed font-semibold">{{ $job->solution_applied }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Status Log Timeline -->
            @if($job->statusLogs && $job->statusLogs->isNotEmpty())
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3 mb-4">Riwayat Status</h2>
                <div class="relative border-l border-slate-800 ml-3 pl-4 space-y-5">
                    @foreach($job->statusLogs as $log)
                        <div class="relative">
                            <div class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-slate-800 border-2 border-slate-950 ring-4 ring-slate-900"></div>
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <span class="text-[10px] text-slate-500 block">{{ $log->created_at->format('d M Y H:i') }} WIB</span>
                                    <span class="text-xs font-semibold text-slate-200 mt-0.5 block">
                                        → <span class="text-emerald-400">{{ strtoupper(str_replace('_', ' ', $log->to_status)) }}</span>
                                    </span>
                                    @if($log->notes)
                                        <span class="text-[10px] text-slate-400 italic">"{{ $log->notes }}"</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-500 bg-slate-950 px-2 py-0.5 rounded border border-slate-800 whitespace-nowrap">
                                    {{ $log->changer->name ?? 'System' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar Actions (Right side - 1 col) -->
        <div class="space-y-6">

            {{-- ====== AKSI: Mulai Pekerjaan ====== --}}
            @if(in_array($job->status, ['confirmed', 'assigned']))
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Aksi Pekerjaan</h2>
                    <form action="{{ route('technician.jobs.start', $job->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-3 rounded-xl text-sm shadow-md transition-colors">
                            ▶ Mulai Pekerjaan
                        </button>
                    </form>
                    <p class="text-xs text-slate-500 text-center">Menandakan Anda telah tiba di lokasi atau mulai memeriksa perangkat.</p>
                </div>
            @endif

            {{-- ====== AKSI: Diagnosa (in_progress / diagnosing) ====== --}}
            @if(in_array($job->status, ['in_progress', 'diagnosing']))
                <div class="bg-slate-900 border border-emerald-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">📋 Isi / Update Diagnosa</h2>
                    <form action="{{ route('technician.jobs.diagnose', $job->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="diagnosis" class="block text-xs font-semibold text-slate-400 mb-2">Hasil Diagnosa Kerusakan</label>
                            <textarea name="diagnosis" id="diagnosis" rows="4" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Jelaskan temuan kerusakan hardware/software perangkat...">{{ old('diagnosis', $job->diagnosis) }}</textarea>
                        </div>

                        <!-- Biaya Diagnosa -->
                        <div>
                            <label for="diagnosis_fee" class="block text-xs font-semibold text-cyan-400 mb-2">⚕ Biaya Diagnosa (Rp)</label>
                            <input type="number" name="diagnosis_fee" id="diagnosis_fee" min="0"
                                value="{{ old('diagnosis_fee', $job->diagnosis_fee ?? 0) }}"
                                class="w-full bg-slate-950 border border-cyan-800/50 focus:border-cyan-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                placeholder="0">
                            <p class="text-[10px] text-slate-500 mt-1">Biaya diagnosa dikenakan bila customer membatalkan booking setelah diagnosa.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="service_cost" class="block text-xs font-semibold text-slate-400 mb-2">Estimasi Jasa (Rp)</label>
                                <input type="number" name="service_cost" id="service_cost"
                                    value="{{ old('service_cost', $job->service_cost ?? 0) }}"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                            </div>
                            <div>
                                <label for="parts_cost" class="block text-xs font-semibold text-slate-400 mb-2">Biaya Sparepart (Rp)</label>
                                <input type="number" name="parts_cost" id="parts_cost"
                                    value="{{ old('parts_cost', $job->parts_cost ?? 0) }}"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-3 rounded-xl text-xs shadow-md transition-all">
                            Simpan Diagnosa &amp; Biaya
                        </button>
                    </form>
                </div>
            @endif

            {{-- ====== UPDATE STATUS (semua status aktif kecuali cancelled/completed) ====== --}}
            @if(!in_array($job->status, ['pending', 'cancelled', 'completed', 'delivered']))
                <div class="bg-slate-900 border border-indigo-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-base text-slate-100 border-b border-slate-800 pb-3">🔄 Perbarui Status Perbaikan</h2>
                    <p class="text-[11px] text-slate-400">Pilih status terkini dan tambahkan catatan. Status ini akan tercatat di log dan dilihat admin.</p>

                    <form action="{{ route('technician.jobs.update-status', $job->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="status_update" class="block text-xs font-semibold text-slate-400 mb-1.5">Status Baru</label>
                            <select name="status" id="status_update" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2.5 text-xs text-slate-100 outline-none">
                                @php
                                    $statusOpts = [
                                        'in_progress' => ['label' => 'IN PROGRESS — Sedang dikerjakan',   'color' => 'text-indigo-400'],
                                        'diagnosing'  => ['label' => 'DIAGNOSING — Sedang diagnosa',      'color' => 'text-cyan-400'],
                                        'repairing'   => ['label' => 'REPAIRING — Sedang perbaikan',      'color' => 'text-purple-400'],
                                        'testing'     => ['label' => 'TESTING — Sedang pengujian',        'color' => 'text-teal-400'],
                                        'completed'   => ['label' => 'COMPLETED — Perbaikan selesai',     'color' => 'text-emerald-400'],
                                    ];
                                @endphp
                                @foreach($statusOpts as $val => $opt)
                                    <option value="{{ $val }}" {{ $job->status === $val ? 'selected' : '' }}>
                                        {{ $opt['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status_notes" class="block text-xs font-semibold text-slate-400 mb-1.5">Catatan ke Admin (Opsional)</label>
                            <textarea name="notes" id="status_notes" rows="2"
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Misal: Sparepart sudah diganti, sedang uji coba..."></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold py-2.5 rounded-xl text-xs shadow-md transition-all">
                            Kirim Update Status
                        </button>
                    </form>
                </div>
            @endif

            {{-- ====== Selesaikan Perbaikan (jika sudah ada diagnosis) ====== --}}
            @if(in_array($job->status, ['repairing', 'testing', 'diagnosing']) && $job->diagnosis)
                <div class="bg-slate-900 border border-emerald-500/20 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-base text-emerald-400 border-b border-slate-800 pb-3">✅ Selesaikan Perbaikan</h2>
                    <form action="{{ route('technician.jobs.complete', $job->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="solution_applied" class="block text-xs font-semibold text-slate-400 mb-2">Solusi yang Diterapkan</label>
                            <textarea name="solution_applied" id="solution_applied" rows="3" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Sebutkan solusi / perbaikan yang telah berhasil diterapkan..."></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-2.5 rounded-xl text-xs shadow-md transition-all">
                            Tandai Selesai
                        </button>
                    </form>
                </div>
            @endif

            {{-- Completed state --}}
            @if(in_array($job->status, ['completed', 'delivered']))
                <div class="bg-emerald-950/30 border border-emerald-500/30 rounded-2xl p-6 shadow-md text-center space-y-2">
                    <span class="text-3xl">🎉</span>
                    <p class="text-sm font-bold text-emerald-400">Pekerjaan Selesai!</p>
                    <p class="text-xs text-slate-400">Terima kasih telah menyelesaikan perbaikan ini.</p>
                </div>
            @endif

            <!-- Cost Overview -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Biaya</h2>
                
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-cyan-400">Biaya Diagnosa:</span>
                        <span class="text-cyan-300 font-semibold">Rp {{ number_format($job->diagnosis_fee ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Biaya Jasa:</span>
                        <span class="text-slate-300">Rp {{ number_format($job->service_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Biaya Spareparts:</span>
                        <span class="text-slate-300">Rp {{ number_format($job->parts_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-800 pt-3">
                        <span class="text-slate-400 font-semibold">Total:</span>
                        <span class="text-emerald-400 font-bold">Rp {{ number_format($job->total_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
