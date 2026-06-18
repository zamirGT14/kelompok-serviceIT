@extends('layouts.admin')

@section('content')
@php
    $isEdit = isset($product);
@endphp
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">
            {{ $isEdit ? 'Edit Data Sparepart' : 'Tambah Sparepart Baru' }}
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            {{ $isEdit ? 'Ubah rincian harga, penyesuaian stok, atau detail deskripsi barang sparepart' : 'Lengkapi formulir di bawah ini untuk menambahkan barang inventori baru ke katalog' }}
        </p>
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

    <form action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- General Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Umum</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Barang / Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required autofocus
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: SSD V-GeN 512GB SATA">
                </div>

                <div>
                    <label for="product_category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kategori Produk</label>
                    <select name="product_category_id" id="product_category_id" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('product_category_id', $product->product_category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="sku" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">SKU Kode Produk</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: HDD-SEAGATE-1TB">
                </div>

                <div>
                    <label for="weight_gram" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Berat Barang (Gram)</label>
                    <input type="number" name="weight_gram" id="weight_gram" value="{{ old('weight_gram', $product->weight_gram ?? '100') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="Masukkan deskripsi detail spesifikasi sparepart...">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
        </div>

        <!-- Pricing & Inventory -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Harga & Stok Gudang</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="cost_price" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Harga Modal / Beli</label>
                    <input type="number" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all"
                        placeholder="Contoh: 350000">
                </div>

                <div>
                    <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Harga Jual</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all"
                        placeholder="Contoh: 450000">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="stock" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Stok Tersedia</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="stock_min_threshold" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Batas Minimum Stok (Peringatan)</label>
                    <input type="number" name="stock_min_threshold" id="stock_min_threshold" value="{{ old('stock_min_threshold', $product->stock_min_threshold ?? '5') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="is_active" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Produk</label>
                    <select name="is_active" id="is_active" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="1" {{ old('is_active', $product->is_active ?? '1') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $product->is_active ?? '') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Product Images Section -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Gambar Produk</h2>

            @if($isEdit && isset($product->images) && $product->images->count() > 0)
                <div class="space-y-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Gambar Saat Ini</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($product->images as $image)
                            <div class="relative group bg-slate-950 border border-slate-800 rounded-xl overflow-hidden p-2">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-32 object-cover rounded-lg">
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                    <button type="button" onclick="confirmDeleteImage({{ $image->id }})" class="bg-red-600 hover:bg-red-500 text-white p-2 rounded-lg text-xs font-bold transition-all">
                                        Hapus
                                    </button>
                                </div>
                                @if($image->is_primary)
                                    <span class="absolute top-3 left-3 bg-indigo-600 text-white text-[10px] uppercase font-bold px-2 py-0.5 rounded">Primary</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="space-y-3">
                <label for="images" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Upload Gambar Baru (Maksimal 5 file, format JPEG/PNG/JPG/GIF/WebP, maks 2MB per file)</label>
                <div class="relative border-2 border-dashed border-slate-800 hover:border-slate-700 transition-colors rounded-xl p-8 text-center cursor-pointer bg-slate-950/50" onclick="document.getElementById('images').click()">
                    <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden" onchange="previewImages(event)">
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-slate-500" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="text-sm text-slate-300 font-semibold">Klik untuk memilih gambar atau seret file ke sini</p>
                        <p class="text-xs text-slate-500">Mendukung JPEG, PNG, JPG, GIF, WebP hingga 2MB</p>
                    </div>
                </div>
                <div id="image-previews" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-4 hidden">
                    <!-- previews will be inserted here dynamically -->
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-3 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-850 transition-colors">
                Batal
            </a>
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
        </div>
    </form>

    @if($isEdit)
        <form id="delete-image-form" action="" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <script>
        function previewImages(event) {
            const previewContainer = document.getElementById('image-previews');
            previewContainer.innerHTML = '';
            
            const files = event.target.files;
            if (files.length > 0) {
                previewContainer.classList.remove('hidden');
                for (let i = 0; i < Math.min(files.length, 5); i++) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'relative bg-slate-950 border border-slate-800 rounded-xl overflow-hidden p-2';
                        div.innerHTML = `
                            <img src="${e.target.result}" class="w-full h-32 object-cover rounded-lg">
                            <span class="absolute top-3 left-3 bg-slate-900/80 text-slate-300 text-[10px] uppercase font-bold px-2 py-0.5 rounded">Preview</span>
                        `;
                        previewContainer.appendChild(div);
                    }
                    reader.readAsDataURL(files[i]);
                }
            } else {
                previewContainer.classList.add('hidden');
            }
        }

        @if($isEdit)
        function confirmDeleteImage(imageId) {
            if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
                const form = document.getElementById('delete-image-form');
                form.action = `/admin/products/images/${imageId}`;
                form.submit();
            }
        }
        @endif
    </script>
</div>
@endsection
