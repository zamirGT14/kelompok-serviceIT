@extends('layouts.technician')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-emerald-950/20 via-slate-900 to-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
        <h1 class="font-outfit font-extrabold text-3xl text-slate-100 mb-2">Semangat Bekerja, {{ auth()->user()->name }}!</h1>
        <p class="text-slate-400 text-sm">Konsol Teknisi ITSMS. Kelola tugas perbaikan hari ini dan bantu customer menyelesaikan kendala IT mereka.</p>
    </div>

    <!-- Stats row -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $todayJobs->count() }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Tugas Hari Ini</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $todayJobs->count() }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $activeJobs }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Job Aktif</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $activeJobs }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $completedJobs }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Selesai</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $completedJobs }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $pendingConsultations }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Konsultasi Pending</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $pendingConsultations }}</h3>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Shortcuts -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Aksi Cepat Teknisi</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('technician.jobs.index') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-emerald-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">🔧</span>
                <span class="font-semibold text-slate-200">Semua Tugas Service</span>
                <span class="text-xs text-slate-500 mt-1">Daftar penugasan perbaikan</span>
            </a>

            <a href="{{ route('technician.schedule.index') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-emerald-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">📅</span>
                <span class="font-semibold text-slate-200">Atur Jadwal Kerja</span>
                <span class="text-xs text-slate-500 mt-1">Kelola kalender ketersediaan</span>
            </a>

            <a href="{{ route('technician.consultations.index') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-emerald-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">💬</span>
                <span class="font-semibold text-slate-200">Chat Konsultasi</span>
                <span class="text-xs text-slate-500 mt-1">Jawab pertanyaan customer</span>
            </a>
        </div>
    </div>

    <!-- Today's Jobs List -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Jadwal Perbaikan Hari Ini</h2>

        @if($todayJobs->isEmpty())
            <div class="text-center py-10 bg-slate-950 border border-slate-800 border-dashed rounded-xl">
                <p class="text-slate-500 text-sm">Tidak ada jadwal perbaikan untuk hari ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Rencana Waktu</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($todayJobs as $job)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-emerald-400">{{ $job->booking_number }}</td>
                                <td class="px-6 py-4 font-medium text-slate-200">{{ $job->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $job->device_type }} ({{ $job->device_brand }})</td>
                                <td class="px-6 py-4">{{ $job->scheduled_time }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'diagnosing' => 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
                                            'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $color = $statusColors[$job->status] ?? 'bg-slate-550 text-slate-400';
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                        {{ strtoupper(str_replace('_', ' ', $job->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('technician.jobs.show', $job->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-100 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Kerjakan
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
