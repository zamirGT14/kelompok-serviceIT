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
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Customer & Perangkat</h2>
                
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
                        <span class="text-slate-500 block text-xs">Tipe Kunjungan</span>
                        <span class="text-slate-200 font-semibold">{{ $job->location_type === 'on_site' ? 'Panggil ke Rumah' : 'Bawa ke Toko' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Jadwal Rencana</span>
                        <span class="text-slate-200 font-semibold">{{ date('d M Y', strtotime($job->scheduled_date)) }} ({{ $job->scheduled_time }})</span>
                    </div>
                </div>

                @if($job->location_type === 'on_site')
                    <div class="pt-2 border-t border-slate-850">
                        <span class="text-slate-500 block text-xs">Alamat Kunjungan Customer</span>
                        <span class="text-slate-200 text-sm font-semibold mt-0.5">{{ $job->service_address }}, Kel. {{ $job->village }}, Kec. {{ $job->district }}, Samarinda</span>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-850">
                    <span class="text-slate-500 block text-xs">Deskripsi Kerusakan Customer</span>
                    <p class="text-slate-300 text-sm mt-1 bg-slate-950 border border-slate-800 rounded-xl p-4 leading-relaxed whitespace-pre-line">{{ $job->problem_description }}</p>
                </div>
            </div>

            <!-- Internal Diagnosis & Solution logs -->
            @if($job->diagnosis)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                    <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Hasil Diagnosa & Rencana Perbaikan</h2>
                    <div>
                        <span class="text-slate-500 block text-xs">Diagnosa Terakhir</span>
                        <p class="text-slate-200 text-sm mt-1 bg-slate-950 border border-slate-850 rounded-xl p-4 leading-relaxed">{{ $job->diagnosis }}</p>
                    </div>

                    @if($job->solution_applied)
                        <div>
                            <span class="text-slate-500 block text-xs">Solusi yang Diterapkan</span>
                            <p class="text-emerald-400 text-sm mt-1 bg-slate-950 border border-slate-850 rounded-xl p-4 leading-relaxed font-semibold">{{ $job->solution_applied }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Sidebar Actions (Right side - 1 col) -->
        <div class="space-y-6">
            <!-- Dynamic Form Actions based on status -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Aksi Pekerjaan</h2>
                
                @if(in_array($job->status, ['confirmed', 'assigned']))
                    <!-- Start Job Button -->
                    <form action="{{ route('technician.jobs.start', $job->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-3 rounded-xl text-sm shadow-md transition-colors">
                            Mulai Pekerjaan (Start)
                        </button>
                    </form>
                    <p class="text-xs text-slate-500 text-center">Menandakan Anda telah tiba di lokasi atau mulai memeriksa perangkat.</p>
                
                @elseif($job->status === 'in_progress' || $job->status === 'diagnosing')
                    <!-- Diagnose Form -->
                    <form action="{{ route('technician.jobs.diagnose', $job->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="diagnosis" class="block text-xs font-semibold text-slate-400 mb-2">Hasil Diagnosa Kerusakan</label>
                            <textarea name="diagnosis" id="diagnosis" rows="4" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                placeholder="Jelaskan temuan kerusakan hardware/software perangkat..."></textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="service_cost" class="block text-xs font-semibold text-slate-400 mb-2">Estimasi Jasa (Rp)</label>
                                <input type="number" name="service_cost" id="service_cost" value="{{ $job->service_cost ?? 0 }}"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                            </div>
                            <div>
                                <label for="parts_cost" class="block text-xs font-semibold text-slate-400 mb-2">Biaya Sparepart (Rp)</label>
                                <input type="number" name="parts_cost" id="parts_cost" value="{{ $job->parts_cost ?? 0 }}"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                            </div>
                        </div>

                        <button type="submit" 
                            class="w-full bg-emerald-500 hover:bg-emerald-650 text-slate-950 font-bold py-3 rounded-xl text-xs shadow-md transition-all">
                            Simpan Diagnosa & Biaya
                        </button>
                    </form>
                    
                    @if($job->diagnosis)
                        <!-- If diagnosed, allow complete too -->
                        <div class="border-t border-slate-850 pt-4">
                            <form action="{{ route('technician.jobs.complete', $job->id) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="solution_applied" class="block text-xs font-semibold text-slate-400 mb-2">Solusi Perbaikan</label>
                                    <textarea name="solution_applied" id="solution_applied" rows="3" required
                                        class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                                        placeholder="Sebutkan solusi / perbaikan yang telah sukses diterapkan..."></textarea>
                                </div>
                                <button type="submit" 
                                    class="w-full bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold py-2.5 rounded-xl text-xs shadow-md transition-all">
                                    Selesaikan Perbaikan
                                </button>
                            </form>
                        </div>
                    @endif

                @elseif(in_array($job->status, ['completed', 'delivered']))
                    <div class="text-center py-6 text-sm text-emerald-400 font-semibold">
                        <span>Pekerjaan ini telah berhasil diselesaikan.</span>
                    </div>
                @else
                    <div class="text-center py-6 text-xs text-slate-500">
                        <span>Pekerjaan tidak dapat diproses (Status: {{ strtoupper($job->status) }}).</span>
                    </div>
                @endif
            </div>

            <!-- Cost Overview -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Biaya</h2>
                
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-550">Biaya Jasa:</span>
                        <span class="text-slate-350">Rp {{ number_format($job->service_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-550">Biaya Spareparts:</span>
                        <span class="text-slate-350">Rp {{ number_format($job->parts_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-850 pt-3">
                        <span class="text-slate-400 font-semibold">Total Pendapatan:</span>
                        <span class="text-emerald-400 font-bold">Rp {{ number_format($job->total_cost ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
