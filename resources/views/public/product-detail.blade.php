@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 pb-16">
    <!-- Breadcrumb or Back Link -->
    <div class="text-xs text-slate-500">
        <a href="{{ route('products') }}" class="hover:text-indigo-400">← Kembali ke Toko</a>
    </div>

    @if($errors->any())
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Image & Description Panel -->
        <div class="space-y-6">
            <!-- Product Image -->
            <div class="aspect-square bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center font-outfit text-slate-700 text-lg font-extrabold shadow shadow-indigo-500/5">
                NO IMAGE
            </div>

            <!-- Description -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-3">
                <h3 class="font-outfit font-bold text-slate-100 text-sm uppercase tracking-wider">Deskripsi Produk</h3>
                <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-line">{{ $product->description ?? 'Tidak ada deskripsi detail untuk produk ini.' }}</p>
            </div>
        </div>

        <!-- Buy / Checkout Panel -->
        <div class="space-y-6">
            <!-- Info Header -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <div>
                    <span class="text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-0.5 rounded capitalize">{{ $product->category->name ?? 'Hardware' }}</span>
                    <h1 class="font-outfit font-extrabold text-2xl text-slate-100 mt-2">{{ $product->name }}</h1>
                    <span class="text-[10px] text-slate-500 font-mono mt-1 block">SKU: {{ $product->sku }}</span>
                </div>

                <div class="flex justify-between items-center border-t border-slate-800/80 pt-4">
                    <span class="text-slate-500 text-xs">Harga Satuan</span>
                    <span class="text-2xl font-bold text-indigo-400">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs border-t border-slate-800/80 pt-4">
                    <div>
                        <span class="text-slate-550 block">Stok Tersedia</span>
                        <strong class="{{ $product->stock > 0 ? 'text-slate-200' : 'text-red-400' }}">{{ $product->stock }} barang</strong>
                    </div>
                    <div>
                        <span class="text-slate-550 block">Berat Barang</span>
                        <strong class="text-slate-200">{{ $product->weight_gram }} gram</strong>
                    </div>
                </div>
            </div>

            <!-- Checkout Form (If Logged In & Active Customer) -->
            @auth
                @if(auth()->user()->role === 'customer')
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                        <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Form Pemesanan Instan</h2>
                        
                        @if($product->stock <= 0)
                            <p class="text-sm text-red-400 text-center font-bold py-4">Stok produk sedang habis. Pemesanan tidak dapat diproses.</p>
                        @else
                            <form action="{{ route('customer.orders.checkout') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="items[0][product_id]" value="{{ $product->id }}">
                                
                                <div>
                                    <label for="quantity" class="block text-xs font-semibold text-slate-400 mb-2">Jumlah Pembelian</label>
                                    <input type="number" name="items[0][quantity]" id="quantity" value="1" min="1" max="{{ $product->stock }}" required
                                        class="w-32 bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2 text-sm text-slate-100 outline-none">
                                </div>

                                <div class="space-y-3 pt-2 border-t border-slate-850">
                                    <h3 class="text-xs font-bold text-slate-450 uppercase tracking-wider">Detail Pengiriman</h3>
                                    
                                    <div>
                                        <label for="shipping_name" class="block text-[10px] font-semibold text-slate-400 mb-1">Nama Penerima</label>
                                        <input type="text" name="shipping_name" id="shipping_name" value="{{ auth()->user()->name }}" required
                                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                    </div>

                                    <div>
                                        <label for="shipping_phone" class="block text-[10px] font-semibold text-slate-400 mb-1">Nomor Telepon</label>
                                        <input type="text" name="shipping_phone" id="shipping_phone" value="{{ auth()->user()->phone }}" required
                                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                    </div>

                                    <div>
                                        <label for="shipping_address" class="block text-[10px] font-semibold text-slate-400 mb-1">Alamat Penerima</label>
                                        <textarea name="shipping_address" id="shipping_address" rows="2" required
                                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">{{ auth()->user()->customerProfile->address ?? '' }}</textarea>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label for="shipping_city" class="block text-[10px] font-semibold text-slate-400 mb-1">Kota</label>
                                            <input type="text" name="shipping_city" id="shipping_city" value="{{ auth()->user()->customerProfile->city ?? '' }}" required
                                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                        </div>

                                        <div>
                                            <label for="shipping_method" class="block text-[10px] font-semibold text-slate-400 mb-1">Kurir</label>
                                            <select name="shipping_method" id="shipping_method" required
                                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none">
                                                <option value="JNE">JNE Reguler</option>
                                                <option value="J&T">J&T Express</option>
                                                <option value="POS-INDONESIA">POS Indonesia</option>
                                                <option value="GO-SEND">GO-SEND Instant</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="notes" class="block text-[10px] font-semibold text-slate-400 mb-1">Catatan Tambahan (Opsional)</label>
                                        <textarea name="notes" id="notes" rows="1"
                                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-slate-100 outline-none"
                                            placeholder="Contoh: Warna cadangan, taruh di pos satpam..."></textarea>
                                    </div>
                                </div>

                                <button type="submit" 
                                    class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-650 hover:to-cyan-650 text-slate-950 font-bold py-3 rounded-xl text-sm shadow-md transition-all mt-4">
                                    Beli Sekarang (Checkout)
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md text-center py-6 text-xs text-slate-500">
                        <span>Pemesanan sparepart hanya dapat dilakukan oleh akun Customer. Anda login sebagai <strong>{{ auth()->user()->role }}</strong>.</span>
                    </div>
                @endif
            @else
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md text-center py-8 space-y-3">
                    <p class="text-sm text-slate-400">Silakan login terlebih dahulu untuk melakukan pemesanan spareparts ini.</p>
                    <a href="{{ route('login') }}" 
                        class="bg-indigo-500 hover:bg-indigo-600 text-slate-950 font-bold px-6 py-2.5 rounded-xl text-xs shadow-md transition-colors inline-block">
                        Login Ke Akun
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
