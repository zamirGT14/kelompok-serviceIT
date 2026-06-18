@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Laporan & Analisis Data</h1>
            <p class="text-sm text-slate-400 mt-1">Pantau perkembangan bisnis dan performa keuangan bulanan</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('admin.reports.export-pdf') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="report_type" value="revenue">
                <button type="submit" class="bg-red-650 hover:bg-red-700 text-slate-100 font-semibold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                    📄 Export PDF
                </button>
            </form>
            <form action="{{ route('admin.reports.export-excel') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="report_type" value="revenue">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                    📊 Export Excel
                </button>
            </form>
        </div>
    </div>

    <!-- Reports Sub-navigation Tabs -->
    <div class="border-b border-slate-800 flex gap-4 text-sm font-semibold">
        <a href="{{ route('admin.reports.revenue') }}" class="border-b-2 border-indigo-500 text-indigo-400 px-4 py-2">
            Laporan Pendapatan
        </a>
        <a href="{{ route('admin.reports.bookings') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Laporan Booking Service
        </a>
        <a href="{{ route('admin.reports.technicians') }}" class="text-slate-400 hover:text-slate-200 px-4 py-2 transition-colors">
            Performa Teknisi
        </a>
    </div>

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
            <span class="text-slate-500 text-xs font-semibold uppercase tracking-wider block">Total Pendapatan Perbaikan</span>
            <h3 class="text-xl font-bold text-slate-100 mt-2">Rp {{ number_format($bookingTotal, 0, ',', '.') }}</h3>
        </div>
        
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
            <span class="text-slate-500 text-xs font-semibold uppercase tracking-wider block">Total Penjualan Sparepart</span>
            <h3 class="text-xl font-bold text-slate-100 mt-2">Rp {{ number_format($orderTotal, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md bg-gradient-to-r from-indigo-950/20 to-cyan-950/20">
            <span class="text-indigo-400 text-xs font-semibold uppercase tracking-wider block">Total Akumulasi Pendapatan</span>
            <h3 class="text-2xl font-bold text-slate-100 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Monthly Revenue Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h2 class="font-outfit font-bold text-lg text-slate-100 mb-4">Grafik Pendapatan Bulanan</h2>
        
        @if($monthlyRevenue->isEmpty())
            <div class="text-center py-10">
                <p class="text-slate-500 text-sm">Belum ada data pendapatan bulanan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Bulan</th>
                            <th class="px-6 py-4 text-right">Total Pendapatan Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($monthlyRevenue as $row)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-200">{{ date('F Y', strtotime($row->month . '-01')) }}</td>
                                <td class="px-6 py-4 text-right font-bold text-indigo-400">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
