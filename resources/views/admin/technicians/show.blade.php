@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header/Profile Info -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex flex-col sm:flex-row items-center gap-6 justify-between">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-2xl border border-indigo-500/25">
                {{ substr($technician->name, 0, 2) }}
            </div>
            <div>
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">{{ $technician->name }}</h1>
                <p class="text-sm text-slate-400 mt-0.5">{{ $technician->email }} | {{ $technician->phone ?? '-' }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-xs bg-slate-950 px-2 py-0.5 rounded border border-slate-800 text-amber-400 font-semibold">★ {{ number_format($technician->technicianProfile->rating_avg ?? 0.0, 1) }} / 5.0 Rating</span>
                    <span class="text-xs bg-slate-950 px-2 py-0.5 rounded border border-slate-800 text-indigo-400 font-semibold">{{ $technician->technicianProfile->total_jobs_done ?? 0 }} Selesai</span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            @php
                $techStatuses = [
                    'available' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'busy' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'off' => 'bg-slate-800 text-slate-500 border border-slate-700',
                ];
                $status = $technician->technicianProfile->status ?? 'off';
                $color = $techStatuses[$status] ?? 'bg-slate-850 text-slate-400';
            @endphp
            <span class="px-3.5 py-2 text-xs font-semibold rounded-full {{ $color }}">
                STATUS: {{ strtoupper($status) }}
            </span>
            <a href="{{ route('admin.technicians.edit', $technician->id) }}" class="text-xs bg-slate-800 hover:bg-slate-755 text-slate-100 font-semibold px-4 py-2 rounded-xl border border-slate-700 transition-colors">
                Edit Profil
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Bio & Specialty Detail (1 col) -->
        <div class="space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Profil Detil</h2>
                
                <div>
                    <span class="text-slate-500 block text-xs">Bio Singkat</span>
                    <p class="text-slate-300 text-sm mt-1 leading-relaxed italic">
                        "{{ $technician->technicianProfile->bio ?? 'Tidak ada deskripsi bio.' }}"
                    </p>
                </div>

                <div>
                    <span class="text-slate-500 block text-xs mb-2">Spesialisasi</span>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($technician->technicianProfile->specializations ?? [] as $spec)
                            <span class="px-2.5 py-1 text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded-lg capitalize">{{ $spec }}</span>
                        @empty
                            <span class="text-xs text-slate-600">Tidak ada</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Customer Reviews (Right panel) -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Ulasan Customer</h2>
                
                @if($technician->reviewsAsTechnician->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada ulasan dari customer.</p>
                @else
                    <div class="space-y-4">
                        @foreach($technician->reviewsAsTechnician as $review)
                            <div class="bg-slate-950 border border-slate-850 rounded-xl p-4 space-y-2">
                                <div class="flex justify-between items-center text-xs">
                                    <strong class="text-slate-300">{{ $review->customer->name ?? '-' }}</strong>
                                    <span class="text-amber-400 font-bold">★ {{ $review->rating }}</span>
                                </div>
                                <p class="text-xs text-slate-400 leading-relaxed italic">"{{ $review->comment }}"</p>
                                <span class="text-[9px] text-slate-600 block text-right">{{ $review->created_at->format('d-m-Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Job Workload (Left panel - 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Daftar Penugasan Service</h2>
                
                @if($technician->bookingsAsTechnician->isEmpty())
                    <div class="text-center py-10 bg-slate-950 border border-slate-850 border-dashed rounded-xl">
                        <p class="text-slate-500 text-xs">Belum ada tugas perbaikan di-assign ke teknisi ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-300">
                            <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase border-b border-slate-800">
                                <tr>
                                    <th class="px-4 py-3">No Booking</th>
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Perangkat</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Jadwal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-xs">
                                @foreach($technician->bookingsAsTechnician as $job)
                                    <tr class="hover:bg-slate-850/30 transition-colors">
                                        <td class="px-4 py-3 font-mono font-semibold text-indigo-400">
                                            <a href="{{ route('admin.bookings.show', $job->id) }}" class="hover:underline">{{ $job->booking_number }}</a>
                                        </td>
                                        <td class="px-4 py-3">{{ $job->customer->name ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $job->device_type }} ({{ $job->device_brand }})</td>
                                        <td class="px-4 py-3">
                                            @php
                                                $sColors = [
                                                    'pending' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                                    'confirmed' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                                    'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                                    'in_progress' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                                                    'completed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                                    'cancelled' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                                                ];
                                                $sColor = $sColors[$job->status] ?? 'bg-slate-800 text-slate-400';
                                            @endphp
                                            <span class="px-2 py-0.5 rounded {{ $sColor }}">
                                                {{ strtoupper(str_replace('_', ' ', $job->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">{{ date('d-m-Y', strtotime($job->scheduled_date)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
