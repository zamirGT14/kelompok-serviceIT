@extends('layouts.app')

@section('content')
<div class="space-y-12 pb-16">
    <!-- Title Header -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-md">
        <h1 class="font-outfit font-extrabold text-3xl text-slate-100">Katalog Layanan IT Service</h1>
        <p class="text-sm text-slate-400 mt-1">Daftar estimasi biaya jasa perbaikan hardware, software, dan networking</p>
    </div>

    <!-- Category Listings Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($categories as $category)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit font-bold">
                        {{ substr($category->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-outfit font-bold text-lg text-slate-200">{{ $category->name }}</h2>
                        <span class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Estimasi: Rp {{ number_format($category->price_estimate_min, 0, ',', '.') }} - Rp {{ number_format($category->price_estimate_max, 0, ',', '.') }}</span>
                    </div>
                </div>

                <p class="text-xs text-slate-400 leading-relaxed">{{ $category->description }}</p>

                <!-- Detailed Services -->
                <div class="bg-slate-950 rounded-xl p-4 border border-slate-850 space-y-3">
                    <h3 class="text-xs font-bold text-slate-450 uppercase tracking-wider">Layanan Tersedia</h3>
                    <ul class="divide-y divide-slate-850 text-xs">
                        @forelse($category->services as $service)
                            <li class="py-2.5 flex justify-between items-center">
                                <div>
                                    <span class="text-slate-350 font-medium block">{{ $service->name }}</span>
                                    <span class="text-[10px] text-slate-500 block mt-0.5">{{ $service->description }}</span>
                                </div>
                                <span class="font-bold text-indigo-400">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="py-2.5 text-slate-600 text-center">Belum ada pilihan layanan.</li>
                        @endforelse
                    </ul>
                </div>

                <a href="{{ route('customer.bookings.create') }}" 
                    class="w-full bg-slate-950 border border-slate-800 hover:border-indigo-500 text-slate-300 hover:text-indigo-400 font-semibold py-2.5 rounded-xl text-xs transition-colors block text-center">
                    Booking Jasa Ini
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
