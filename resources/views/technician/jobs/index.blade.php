@extends('layouts.technician')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Daftar Pekerjaan Service</h1>
        <p class="text-sm text-slate-400 mt-1">Seluruh daftar penugasan perbaikan perangkat IT Anda</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($jobs->isEmpty())
            <div class="text-center py-20 bg-slate-900">
                <p class="text-slate-500 text-sm">Anda belum memiliki penugasan service.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Kunjungan</th>
                            <th class="px-6 py-4">Jadwal Perbaikan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($jobs as $job)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-emerald-400">{{ $job->booking_number }}</td>
                                <td class="px-6 py-4 font-medium text-slate-200">{{ $job->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-200">{{ $job->device_type }}</div>
                                    <div class="text-xs text-slate-500">{{ $job->device_brand }} {{ $job->device_model }}</div>
                                </td>
                                <td class="px-6 py-4 capitalize text-xs text-slate-400">{{ $job->location_type === 'on_site' ? 'Panggil ke Rumah' : 'Bawa ke Toko' }}</td>
                                <td class="px-6 py-4">
                                    <div>{{ date('d-m-Y', strtotime($job->scheduled_date)) }}</div>
                                    <div class="text-xs text-slate-500">{{ $job->scheduled_time }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                            'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                        ];
                                        $color = $statusColors[$job->status] ?? 'bg-slate-500/10 text-slate-400';
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                        {{ strtoupper(str_replace('_', ' ', $job->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('technician.jobs.show', $job->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
