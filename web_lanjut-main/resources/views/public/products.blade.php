@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-16">
    <!-- Header -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-md">
        <h1 class="font-outfit font-extrabold text-3xl text-slate-100">Katalog Toko Spareparts</h1>
        <p class="text-sm text-slate-400 mt-1">Suku cadang komputer, laptop, dan printer berkualitas premium dengan garansi terpercaya</p>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @if($products->isEmpty())
            <div class="col-span-full text-center py-20 bg-slate-900 border border-slate-800 border-dashed rounded-2xl">
                <p class="text-slate-500 text-sm">Tidak ditemukan barang sparepart dalam inventori toko saat ini.</p>
            </div>
        @else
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
                            <div class="aspect-video bg-slate-950 border border-slate-800 rounded-xl mb-4 flex items-center justify-center font-outfit text-xs text-slate-650 font-bold">
                                NO IMAGE
                            </div>
                        @endif
                        <span class="text-[9px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded capitalize">{{ $product->category->name ?? 'Hardware' }}</span>
                        
                        <h3 class="font-outfit font-bold text-sm text-slate-200 mt-2 hover:text-indigo-400 transition-colors">
                            <a href="{{ route('product.detail', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                        
                        <div class="mt-2 text-xs flex justify-between">
                            <span class="text-slate-550">Stok: <strong>{{ $product->stock }}</strong></span>
                            @if($product->stock > 0)
                                <span class="text-emerald-450 font-semibold">Tersedia</span>
                            @else
                                <span class="text-red-400 font-semibold">Habis</span>
                            @endif
                        </div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <span class="font-bold text-sm text-slate-200">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <a href="{{ route('product.detail', $product->slug) }}" class="text-xs bg-indigo-500 hover:bg-indigo-650 text-slate-950 font-bold px-3 py-1.5 rounded-lg transition-colors">
                            Beli / Detail
                        </a>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Pagination -->
    <div class="pt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
