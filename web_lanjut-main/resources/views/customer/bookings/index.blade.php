@extends('layouts.customer')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Riwayat Booking Perbaikan</h1>
            <p class="text-sm text-slate-400 mt-1">Daftar seluruh pengajuan perbaikan perangkat Anda</p>
        </div>
        <a href="{{ route('customer.bookings.create') }}" class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all">
            + Booking Service Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($bookings->isEmpty())
            <div class="text-center py-20 bg-slate-900">
                <p class="text-slate-500 text-sm">Anda belum pernah membuat booking perbaikan perangkat.</p>
                <a href="{{ route('customer.bookings.create') }}" class="text-xs text-indigo-400 font-semibold hover:underline mt-2 inline-block">Buat Sekarang</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Kategori Layanan</th>
                            <th class="px-6 py-4">Jadwal Perbaikan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-indigo-400">{{ $booking->booking_number }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-200">{{ $booking->device_type }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->device_brand }} {{ $booking->device_model }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-200">{{ $booking->category->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->services_list }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>{{ date('d M Y', strtotime($booking->scheduled_date)) }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->scheduled_time }}</div>
                                </td>
                                <td class="px-6 py-4">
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
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('customer.bookings.show', $booking->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
