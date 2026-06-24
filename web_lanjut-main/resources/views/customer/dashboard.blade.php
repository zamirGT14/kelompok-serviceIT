@extends('layouts.customer')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-indigo-950 via-slate-900 to-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
        <h1 class="font-outfit font-extrabold text-3xl text-slate-100 mb-2">Halo, {{ auth()->user()->name }}!</h1>
        <p class="text-slate-400">Selamat datang kembali di Customer Portal. Di sini Anda dapat memantau service perangkat IT Anda dan berbelanja sparepart.</p>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $totalBookings }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Booking</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $totalBookings }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $activeCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Booking Aktif</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $activeCount }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $completedBookings }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Service Selesai</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $completedBookings }}</h3>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('customer.bookings.create') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">⚙️</span>
                <span class="font-semibold text-slate-200">Buat Booking Service</span>
                <span class="text-xs text-slate-500 mt-1">Daftar perbaikan perangkat</span>
            </a>
            
            <a href="{{ route('customer.consultations.create') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">💬</span>
                <span class="font-semibold text-slate-200">Konsultasi Teknisi</span>
                <span class="text-xs text-slate-500 mt-1">Tanya jawab kendala IT</span>
            </a>

            <a href="{{ route('products') }}" 
                class="flex flex-col items-center justify-center p-6 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-2xl mb-2 group-hover:scale-110 transition-transform">🛍️</span>
                <span class="font-semibold text-slate-200">Beli Sparepart</span>
                <span class="text-xs text-slate-500 mt-1">Katalog sparepart & aksesoris</span>
            </a>
        </div>
    </div>

    <!-- Active Booking Tracking -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100">Service Berjalan</h2>
            <a href="{{ route('customer.bookings.index') }}" class="text-xs font-semibold text-indigo-400 hover:underline">Lihat Semua</a>
        </div>

        @if($activeBookings->isEmpty())
            <div class="text-center py-10 bg-slate-950 border border-slate-800 border-dashed rounded-xl">
                <p class="text-slate-500 text-sm">Tidak ada booking service aktif saat ini.</p>
                <a href="{{ route('customer.bookings.create') }}" class="text-xs text-indigo-400 font-semibold hover:underline mt-2 inline-block">Mulai Buat Booking</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Layanan / Kategori</th>
                            <th class="px-6 py-4">Teknisi</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($activeBookings as $booking)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-indigo-400">{{ $booking->booking_number }}</td>
                                <td class="px-6 py-4">{{ $booking->device_type }} ({{ $booking->device_brand }})</td>
                                <td class="px-6 py-4">
                                    {{ $booking->services_list ?? $booking->category->name }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $booking->technician->name ?? 'Mencari Teknisi' }}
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
                                    <a href="{{ route('customer.bookings.show', $booking->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-100 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Detail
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
