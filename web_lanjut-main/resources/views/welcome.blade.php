@extends('layouts.app')

@section('content')
<div class="space-y-20 pb-16">
    <!-- Hero Section -->
    <section class="relative min-h-[60vh] flex items-center">
        <div class="max-w-4xl space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-xs font-semibold text-indigo-400">
                <span>✨</span> Solusi IT Service Handal & Profesional
            </div>
            <h1 class="font-outfit font-extrabold text-5xl md:text-6xl tracking-tight leading-none text-slate-100">
                Perbaikan Perangkat IT Anda <br>
                <span class="bg-gradient-to-r from-indigo-400 via-cyan-400 to-emerald-400 bg-clip-text text-transparent">Cepat, Aman & Bergaransi</span>
            </h1>
            <p class="text-lg text-slate-450 leading-relaxed max-w-2xl">
                Kami menyediakan jasa service laptop, komputer, printer, smartphone, dan instalasi jaringan dengan teknisi ahli bersertifikat. Lacak status perbaikan secara langsung dan dapatkan konsultasi gratis!
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="{{ route('customer.bookings.create') }}" 
                    class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 h-12 flex items-center rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.02]">
                    Booking Service Sekarang
                </a>
                <a href="#services" 
                    class="bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 px-8 h-12 flex items-center rounded-xl text-sm font-semibold transition-all">
                    Lihat Katalog Layanan
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="grid grid-cols-2 md:grid-cols-4 gap-6 bg-slate-900/50 border border-slate-800/80 rounded-2xl p-8 shadow-xl">
        <div class="text-center">
            <h3 class="font-outfit font-extrabold text-3xl text-indigo-400">1000+</h3>
            <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Perangkat Diperbaiki</p>
        </div>
        <div class="text-center">
            <h3 class="font-outfit font-extrabold text-3xl text-cyan-400">50+</h3>
            <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Teknisi Ahli</p>
        </div>
        <div class="text-center">
            <h3 class="font-outfit font-extrabold text-3xl text-emerald-400">24/7</h3>
            <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Konsultasi Chat</p>
        </div>
        <div class="text-center">
            <h3 class="font-outfit font-extrabold text-3xl text-purple-400">99.8%</h3>
            <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">Pelanggan Puas</p>
        </div>
    </section>

    <!-- Services Categories Section -->
    <section id="services" class="space-y-8">
        <div class="text-center space-y-2 max-w-2xl mx-auto">
            <h2 class="font-outfit font-extrabold text-3xl text-slate-100">Kategori Layanan Kami</h2>
            <p class="text-sm text-slate-400">Kami menangani berbagai perbaikan perangkat keras dan perangkat lunak secara profesional</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md hover:border-indigo-500 transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-xl mb-4 font-bold">
                            {{ substr($category->name, 0, 1) }}
                        </div>
                        <h3 class="font-outfit font-bold text-lg text-slate-200 mb-2">{{ $category->name }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $category->description }}</p>
                        
                        <ul class="space-y-1.5 text-xs text-slate-400">
                            @foreach($category->services as $serv)
                                <li class="flex items-center gap-2">
                                    <span class="text-indigo-400">✓</span> {{ $serv->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-800/80 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Estimasi Min: <strong class="text-slate-300">Rp {{ number_format($category->price_estimate_min, 0, ',', '.') }}</strong></span>
                        <a href="{{ route('customer.bookings.create') }}" class="text-xs font-bold text-indigo-400 hover:underline">Booking →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="products" class="space-y-8">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="font-outfit font-extrabold text-3xl text-slate-100">Toko Sparepart</h2>
                <p class="text-sm text-slate-450 mt-1">Suku cadang dan perangkat keras berkualitas tinggi, bergaransi resmi</p>
            </div>
            <a href="{{ route('products') }}" class="text-xs font-bold text-indigo-400 hover:underline">Lihat Semua Sparepart →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-md flex flex-col justify-between hover:scale-[1.01] transition-all">
                    <div>
                        @php
                            $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                        @endphp
                        
                        @if($primaryImage)
                            <div class="aspect-video bg-slate-950 border border-slate-800 rounded-xl mb-4 overflow-hidden">
                                <img src="{{ asset('storage/' . $primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="aspect-video bg-slate-950 border border-slate-800 rounded-xl mb-4 flex items-center justify-center font-outfit text-xs text-slate-600 font-bold">
                                NO IMAGE
                            </div>
                        @endif
                        <span class="text-[9px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded capitalize">{{ $product->category->name ?? 'Hardware' }}</span>
                        <h3 class="font-outfit font-bold text-sm text-slate-200 mt-2 hover:text-indigo-400">
                            <a href="{{ route('product.detail', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <span class="font-bold text-sm text-slate-200">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-xs bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition-colors">
                            Beli
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- How It Works -->
    <section class="space-y-8">
        <div class="text-center space-y-2 max-w-2xl mx-auto">
            <h2 class="font-outfit font-extrabold text-3xl text-slate-100">Cara Kerja Layanan</h2>
            <p class="text-sm text-slate-400">Proses perbaikan mudah, transparan, dan dapat dilacak langsung dari portal Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md text-center space-y-3">
                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-outfit text-xl font-bold mx-auto">1</div>
                <h3 class="font-outfit font-bold text-slate-200 text-base">Booking Online</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Pilih kategori kerusakan, isi detail perangkat, tentukan tipe kunjungan (onsite/home service) dan jam rencana.</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md text-center space-y-3">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center font-outfit text-xl font-bold mx-auto">2</div>
                <h3 class="font-outfit font-bold text-slate-200 text-base">Diagnosa & Perbaikan</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Teknisi melakukan diagnosa awal, menginfokan estimasi biaya jasa dan spareparts untuk persetujuan admin & customer.</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md text-center space-y-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-outfit text-xl font-bold mx-auto">3</div>
                <h3 class="font-outfit font-bold text-slate-200 text-base">Perangkat Selesai</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Setelah sukses dites, Anda dapat mengambil perangkat atau dikirimkan kembali ke rumah. Dapatkan garansi service resmi!</p>
            </div>
        </div>
    </section>

    <!-- Consultation CTA -->
    <section id="consultation" class="bg-gradient-to-r from-indigo-950 via-slate-900 to-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="space-y-2">
            <h2 class="font-outfit font-extrabold text-2xl text-slate-100">Ada kendala IT tapi bingung kerusakannya?</h2>
            <p class="text-sm text-slate-400 max-w-xl">Diskusikan dahulu kendala komputer, laptop, atau printer Anda dengan tim teknisi kami secara online dan gratis.</p>
        </div>
        <a href="{{ route('customer.consultations.create') }}" 
            class="bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold px-8 h-12 flex items-center rounded-xl text-sm shadow-md transition-all whitespace-nowrap hover:scale-[1.02]">
            Hubungi Teknisi (Chat)
        </a>
    </section>
</div>
@endsection
