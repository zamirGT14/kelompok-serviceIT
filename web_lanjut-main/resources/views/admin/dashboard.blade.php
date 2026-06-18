@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Dashboard Admin</h1>
            <p class="text-sm text-slate-400 mt-1">Pantau performa layanan IT Service dan status operasional sistem</p>
        </div>
        <div class="text-xs text-slate-500 font-mono">
            Login as: <span class="text-indigo-400 font-bold font-sans">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <!-- KPI Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $totalBookingsToday }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Booking Hari Ini</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $totalBookingsToday }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $pendingBookingsCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Booking Pending</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $pendingBookingsCount }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-outfit text-xl font-bold">
                Rp
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Revenue Bulan Ini</p>
                <h3 class="text-xl font-bold text-slate-100 mt-1">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $techniciansAvailableCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Teknisi Standby</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $techniciansAvailableCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Secondary KPI Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $pendingConsultationsCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Konsultasi Pending</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $pendingConsultationsCount }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $pendingOrdersCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Order Sparepart Pending</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $pendingOrdersCount }}</h3>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center font-outfit text-2xl font-bold">
                {{ $pendingPaymentsCount }}
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Pembayaran Menunggu Verifikasi</p>
                <h3 class="text-2xl font-bold text-slate-100 mt-1">{{ $pendingPaymentsCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Quick Action Admin Buttons -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Navigasi Operasional</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <a href="{{ route('admin.bookings.index') }}" 
                class="flex flex-col items-center justify-center p-4 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-xl mb-1">🛠️</span>
                <span class="font-semibold text-slate-200 text-sm">Kelola Booking</span>
            </a>
            
            <a href="{{ route('admin.technicians.index') }}" 
                class="flex flex-col items-center justify-center p-4 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-xl mb-1">👨‍💻</span>
                <span class="font-semibold text-slate-200 text-sm">Kelola Teknisi</span>
            </a>

            <a href="{{ route('admin.products.index') }}" 
                class="flex flex-col items-center justify-center p-4 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-xl mb-1">📦</span>
                <span class="font-semibold text-slate-200 text-sm">Kelola Produk</span>
            </a>

            <a href="{{ route('admin.reports.index') }}" 
                class="flex flex-col items-center justify-center p-4 bg-slate-950 border border-slate-800 hover:border-indigo-500 rounded-xl transition-all hover:scale-[1.02] text-center group">
                <span class="text-xl mb-1">📊</span>
                <span class="font-semibold text-slate-200 text-sm">Laporan Analisis</span>
            </a>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-outfit font-bold text-lg text-slate-100">Booking Service Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-indigo-400 hover:underline">Lihat Semua</a>
        </div>

        @if($recentBookings->isEmpty())
            <div class="text-center py-10 bg-slate-950 border border-slate-800 border-dashed rounded-xl">
                <p class="text-slate-500 text-sm">Belum ada booking service masuk.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Booking</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Perangkat</th>
                            <th class="px-6 py-4">Layanan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentBookings as $booking)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-indigo-400">{{ $booking->booking_number }}</td>
                                <td class="px-6 py-4">{{ $booking->customer->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $booking->device_type }} ({{ $booking->device_brand }})</td>
                                <td class="px-6 py-4">
                                    {{ $booking->service->name ?? $booking->category->name }}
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
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-100 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Detail / Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Rating & Review Terbaru -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-6">Rating & Review Teknisi Terbaru</h2>

        @if($latestReviews->isEmpty())
            <div class="text-center py-10 bg-slate-950 border border-slate-800 border-dashed rounded-xl">
                <p class="text-slate-500 text-sm">Belum ada review dari pelanggan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($latestReviews as $review)
                    <div class="bg-slate-950 border border-slate-800 rounded-xl p-5 space-y-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-bold text-slate-200 text-sm">{{ $review->customer->name }}</div>
                                <div class="text-xs text-slate-500">Booking: <span class="font-mono">{{ $review->booking->booking_number }}</span></div>
                            </div>
                            <div class="text-amber-400 text-sm font-bold">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                <span class="text-xs text-slate-400 ml-1">({{ $review->rating }}/5)</span>
                            </div>
                        </div>
                        <p class="text-sm text-slate-300 italic">"{{ $review->comment ?? 'Tidak ada komentar' }}"</p>
                        <div class="pt-2 border-t border-slate-900 flex justify-between items-center text-[10px] text-slate-500">
                            <span>Teknisi: <strong class="text-indigo-400">{{ $review->technician->name }}</strong></span>
                            <span>{{ $review->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
