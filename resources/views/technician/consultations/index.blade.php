@extends('layouts.technician')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Daftar Konsultasi Pelanggan</h1>
        <p class="text-sm text-slate-400 mt-1">Daftar seluruh tiket pertanyaan & keluhan kendala IT dari pelanggan</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($consultations->isEmpty())
            <div class="text-center py-20 bg-slate-900">
                <p class="text-slate-500 text-sm">Tidak ada tiket konsultasi didelegasikan kepada Anda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Tiket</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Subjek</th>
                            <th class="px-6 py-4">Kategori Perangkat</th>
                            <th class="px-6 py-4">Prioritas</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($consultations as $consultation)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-emerald-400">{{ $consultation->consultation_number }}</td>
                                <td class="px-6 py-4 font-medium text-slate-200">{{ $consultation->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4 font-medium text-slate-200">{{ $consultation->title }}</td>
                                <td class="px-6 py-4">{{ $consultation->device_category }}</td>
                                <td class="px-6 py-4">
                                    @if($consultation->priority === 'urgent')
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-red-500/10 text-red-400 border border-red-500/20">URGENT</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-850 text-slate-500 border border-slate-800">NORMAL</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statuses = [
                                            'open' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'in_progress' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'closed' => 'bg-slate-800 text-slate-500 border border-slate-700',
                                        ];
                                        $color = $statuses[$consultation->status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                        {{ strtoupper($consultation->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('technician.consultations.show', $consultation->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                                        Buka Tiket
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
