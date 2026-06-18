@extends('layouts.technician')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Jadwal & Ketersediaan Kerja</h1>
        <p class="text-sm text-slate-400 mt-1">Kelola kalender ketersediaan harian Anda untuk menerima penugasan service dari admin</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Update Availability Form (1 col) -->
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Perbarui Ketersediaan</h2>
                
                <form action="{{ route('technician.schedule.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="date" class="block text-xs font-semibold text-slate-400 mb-2">Tanggal</label>
                        <input type="date" name="date" id="date" required
                            class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2.5 text-xs text-slate-100 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="start_time" class="block text-xs font-semibold text-slate-400 mb-2">Jam Mulai</label>
                            <input type="text" name="start_time" id="start_time" value="09:00" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                placeholder="09:00">
                        </div>
                        <div>
                            <label for="end_time" class="block text-xs font-semibold text-slate-400 mb-2">Jam Selesai</label>
                            <input type="text" name="end_time" id="end_time" value="17:00" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                placeholder="17:00">
                        </div>
                    </div>

                    <div>
                        <label for="is_available" class="block text-xs font-semibold text-slate-400 mb-2">Status</label>
                        <select name="is_available" id="is_available" required
                            class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2.5 text-xs text-slate-100 outline-none">
                            <option value="1">STANDBY (Tersedia)</option>
                            <option value="0">OFF (Tidak Tersedia)</option>
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-semibold text-slate-400 mb-2">Catatan Kegiatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="2"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none placeholder-slate-700"
                            placeholder="Contoh: Izin cuti, tugas lapangan di area luar..."></textarea>
                    </div>

                    <button type="submit" 
                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-3 rounded-xl text-xs shadow-md transition-colors">
                        Simpan Jadwal
                    </button>
                </form>
            </div>
        </div>

        <!-- Schedule Listings & Assigned Jobs (2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <!-- Availability List -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Daftar Kalender Ketersediaan Anda</h2>
                
                @if($schedules->isEmpty())
                    <p class="text-xs text-slate-500">Anda belum mengatur jadwal ketersediaan mandiri.</p>
                @else
                    <div class="space-y-3">
                        @foreach($schedules as $sched)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-bold text-slate-200">{{ date('d M Y', strtotime($sched->date)) }}</div>
                                    <div class="text-slate-500 mt-1">Jam Kerja: {{ $sched->start_time }} - {{ $sched->end_time }}</div>
                                    @if($sched->notes)
                                        <div class="text-slate-400 italic mt-0.5">Catatan: "{{ $sched->notes }}"</div>
                                    @endif
                                </div>
                                <div>
                                    @if($sched->is_available)
                                        <span class="px-2.5 py-1 text-[10px] font-bold rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">TERSEDIA</span>
                                    @else
                                        <span class="px-2.5 py-1 text-[10px] font-bold rounded bg-slate-800 text-slate-500 border border-slate-700">OFF (LIBUR)</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Assigned Bookings Calendar List -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Penugasan Kerja Terjadwal</h2>
                
                @if($assignedBookings->isEmpty())
                    <p class="text-xs text-slate-500">Tidak ada penugasan perbaikan dalam antrian mendatang.</p>
                @else
                    <div class="space-y-3">
                        @foreach($assignedBookings as $bk)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-mono text-emerald-400 font-bold">
                                        <a href="{{ route('technician.jobs.show', $bk->id) }}" class="hover:underline">{{ $bk->booking_number }}</a>
                                    </div>
                                    <div class="text-slate-200 mt-1">Pelanggan: <strong>{{ $bk->customer->name ?? '-' }}</strong></div>
                                    <div class="text-slate-400 mt-0.5">Perangkat: {{ $bk->device_type }} ({{ $bk->device_brand }})</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-slate-200">{{ date('d M Y', strtotime($bk->scheduled_date)) }}</div>
                                    <div class="text-slate-500 mt-1">{{ $bk->scheduled_time }}</div>
                                    <span class="px-2 py-0.5 text-[9px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded capitalize block mt-1">{{ $bk->status }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
