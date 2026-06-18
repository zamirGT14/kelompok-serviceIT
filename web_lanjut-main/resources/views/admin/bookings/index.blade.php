@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Kelola Booking Perbaikan</h1>
        <p class="text-sm text-slate-400 mt-1">Daftar seluruh booking service perangkat IT dari customer</p>
    </div>

    <!-- Filter Bar -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-xs text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="No Booking / Nama Customer">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Status</label>
                <select name="status" id="status"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-xs text-slate-100 outline-none transition-all">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="diagnosing" {{ request('status') === 'diagnosing' ? 'selected' : '' }}>Diagnosing</option>
                    <option value="repairing" {{ request('status') === 'repairing' ? 'selected' : '' }}>Repairing</option>
                    <option value="testing" {{ request('status') === 'testing' ? 'selected' : '' }}>Testing</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <label for="date_start" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Mulai Tanggal</label>
                <input type="date" name="date_start" id="date_start" value="{{ request('date_start') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-xs text-slate-100 outline-none transition-all">
            </div>

            <div>
                <label for="date_end" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Hingga Tanggal</label>
                <input type="date" name="date_end" id="date_end" value="{{ request('date_end') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-xs text-slate-100 outline-none transition-all">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" 
                    class="bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors w-full">
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.bookings.index') }}" 
                    class="bg-slate-950 border border-slate-800 hover:bg-slate-800 text-slate-400 font-semibold px-4 py-2.5 rounded-xl text-xs transition-colors block text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Bookings Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($bookings->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan data booking perbaikan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Teknisi</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-indigo-400">{{ $booking->booking_number }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-200">{{ $booking->customer->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $booking->customer->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-200">{{ $booking->device_type }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->device_brand }} {{ $booking->device_model }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $booking->technician->name ?? 'Belum Ditugaskan' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div>{{ date('d-m-Y', strtotime($booking->scheduled_date)) }}</div>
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
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3.5 py-2 rounded-lg border border-slate-700 transition-colors">
                                        Kelola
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
