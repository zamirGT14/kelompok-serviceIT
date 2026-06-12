@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Laporan Performa Teknisi</h1>
            <p class="text-sm text-slate-400 mt-1">Evaluasi hasil kerja, rating kepuasan pelanggan, dan kontribusi pendapatan teknisi</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('admin.reports.export-pdf') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="report_type" value="technician">
                <button type="submit" class="bg-red-650 hover:bg-red-700 text-slate-100 font-semibold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                    📄 Export PDF
                </button>
            </form>
        </div>
    </div>

    <!-- Reports Sub-navigation Tabs -->
    <div class="border-b border-slate-800 flex gap-4 text-sm font-semibold">
        <a href="{{ route('admin.reports.revenue') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Laporan Pendapatan
        </a>
        <a href="{{ route('admin.reports.bookings') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Laporan Booking Service
        </a>
        <a href="{{ route('admin.reports.technicians') }}" class="border-b-2 border-indigo-500 text-indigo-400 px-4 py-2">
            Performa Teknisi
        </a>
    </div>

    <!-- Technicians Performance Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Teknisi</th>
                        <th class="px-6 py-4">Spesialisasi</th>
                        <th class="px-6 py-4">Status Kerja</th>
                        <th class="px-6 py-4 text-center">Service Selesai</th>
                        <th class="px-6 py-4">Rating Pelanggan</th>
                        <th class="px-6 py-4 text-right">Pendapatan Dihasilkan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($technicians as $tech)
                        <tr class="hover:bg-slate-850/30 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-200">{{ $tech->name }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($tech->technicianProfile->specializations ?? [] as $spec)
                                        <span class="px-2 py-0.5 text-[9px] bg-indigo-500/10 text-indigo-400 rounded border border-indigo-500/20 capitalize">{{ $spec }}</span>
                                    @endforeach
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
                            <td class="px-6 py-4 text-center font-semibold text-slate-200">{{ $tech->jobs_count }}</td>
                            <td class="px-6 py-4 font-bold text-amber-400">★ {{ number_format($tech->technicianProfile->rating_avg ?? 0.0, 1) }}</td>
                            <td class="px-6 py-4 text-right font-bold text-indigo-400">Rp {{ number_format($tech->revenue_generated, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
