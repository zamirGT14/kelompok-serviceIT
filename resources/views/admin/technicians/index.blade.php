@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Daftar Teknisi</h1>
            <p class="text-sm text-slate-400 mt-1">Kelola data teknisi, keahlian khusus, dan status ketersediaan kerja mereka</p>
        </div>
        <a href="{{ route('admin.technicians.create') }}" class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all">
            + Daftarkan Teknisi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Technicians Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($technicians->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan data teknisi.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Teknisi</th>
                            <th class="px-6 py-4">Spesialisasi</th>
                            <th class="px-6 py-4">Status Kerja</th>
                            <th class="px-6 py-4 text-center">Job Aktif</th>
                            <th class="px-6 py-4">Rating</th>
                            <th class="px-6 py-4">Status Akun</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($technicians as $tech)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-xs text-indigo-400">
                                            {{ substr($tech->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-200">{{ $tech->name }}</div>
                                            <div class="text-[10px] text-slate-500">{{ $tech->email }} | {{ $tech->phone ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($tech->technicianProfile->specializations ?? [] as $spec)
                                            <span class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-500/10 text-indigo-400 rounded border border-indigo-500/20 capitalize">{{ $spec }}</span>
                                        @empty
                                            <span class="text-xs text-slate-650">Tidak ada</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $techStatuses = [
                                            'available' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'busy' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'off' => 'bg-slate-800 text-slate-500 border border-slate-700',
                                        ];
                                        $status = $tech->technicianProfile->status ?? 'off';
                                        $color = $techStatuses[$status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $color }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $tech->active_jobs_count }}</td>
                                <td class="px-6 py-4 font-semibold text-amber-400">★ {{ number_format($tech->technicianProfile->rating_avg ?? 0.0, 1) }}</td>
                                <td class="px-6 py-4">
                                    @if($tech->is_active)
                                        <span class="text-xs text-emerald-400 font-semibold">Aktif</span>
                                    @else
                                        <span class="text-xs text-red-400 font-semibold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.technicians.show', $tech->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-2.5 py-1.5 rounded border border-slate-700 transition-colors">
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.technicians.edit', $tech->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-2.5 py-1.5 rounded border border-slate-700 transition-colors">
                                            Edit
                                        </a>
                                        @if($tech->is_active)
                                            <form action="{{ route('admin.technicians.destroy', $tech->id) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun teknisi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs bg-red-950/20 hover:bg-red-950 border border-red-500/20 hover:border-red-500/50 text-red-400 font-semibold px-2.5 py-1.5 rounded transition-all">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $technicians->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
