@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Laporan Volume Booking</h1>
            <p class="text-sm text-slate-400 mt-1">Pantau volume dan statistik data service perangkat masuk</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('admin.reports.export-pdf') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="report_type" value="booking">
                <button type="submit" class="bg-red-650 hover:bg-red-700 text-slate-100 font-semibold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                    📄 Export PDF
                </button>
            </form>
            <form action="{{ route('admin.reports.export-excel') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="report_type" value="booking">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                    📊 Export Excel
                </button>
            </form>
        </div>
    </div>

    <!-- Reports Sub-navigation Tabs -->
    <div class="border-b border-slate-800 flex gap-4 text-sm font-semibold">
        <a href="{{ route('admin.reports.revenue') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Laporan Pendapatan
        </a>
        <a href="{{ route('admin.reports.bookings') }}" class="border-b-2 border-indigo-500 text-indigo-400 px-4 py-2">
            Laporan Booking Service
        </a>
        <a href="{{ route('admin.reports.technicians') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Performa Teknisi
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Breakdown by Status -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
            <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Volume berdasarkan Status</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Jumlah Booking</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($statusCounts as $row)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-200 capitalize">{{ str_replace('_', ' ', $row->status) }}</td>
                                <td class="px-6 py-4 text-center font-bold text-indigo-400">{{ $row->count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Breakdown by Category -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
            <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Volume berdasarkan Kategori</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Kategori Layanan</th>
                            <th class="px-6 py-4 text-center">Jumlah Booking</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($categoryCounts as $row)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-200">{{ $row->category->name ?? 'Lainnya' }}</td>
                                <td class="px-6 py-4 text-center font-bold text-indigo-400">{{ $row->count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
