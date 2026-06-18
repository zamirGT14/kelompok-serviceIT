@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div>
            <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Katalog Sparepart & Inventori</h1>
            <p class="text-sm text-slate-400 mt-1">Kelola data sparepart perangkat IT, stok gudang, dan harga jual produk</p>
        </div>
        <div class="flex gap-3">
            <button id="btn-open-import" class="bg-slate-950 border border-slate-800 text-slate-300 hover:text-slate-100 font-semibold px-4 py-2.5 rounded-xl text-sm shadow-md transition-colors flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Import Excel
            </button>
            <a href="{{ route('admin.products.create') }}" class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all">
                + Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Filter/Search Bar -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-4">
            <input type="text" name="search" id="search" value="{{ request('search') }}"
                class="bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-xs text-slate-100 outline-none transition-all placeholder-slate-700 flex-grow"
                placeholder="Cari produk berdasarkan SKU atau Nama Barang...">
            <button type="submit" 
                class="bg-indigo-500 hover:bg-indigo-600 text-slate-950 font-bold px-6 py-2.5 rounded-xl text-xs shadow-md transition-colors">
                Cari Produk
            </button>
            <a href="{{ route('admin.products.index') }}" 
                class="bg-slate-950 border border-slate-800 hover:bg-slate-800 text-slate-400 font-semibold px-4 py-2.5 rounded-xl text-xs transition-colors flex items-center justify-center">
                Reset
            </a>
        </form>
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

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Products Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($products->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan produk sparepart.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">SKU</th>
                            <th class="px-6 py-4">Nama Produk</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-right">Harga Jual</th>
                            <th class="px-6 py-4 text-center">Stok</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($products as $prod)
                            @php
                                $isLowStock = $prod->stock <= $prod->stock_min_threshold;
                            @endphp
                            <tr class="hover:bg-slate-850/30 transition-colors {{ $isLowStock ? 'bg-red-500/5' : '' }}">
                                <td class="px-6 py-4 font-mono font-semibold text-xs text-indigo-400">{{ $prod->sku }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-200">{{ $prod->name }}</div>
                                    @if($isLowStock)
                                        <div class="text-[9px] text-red-400 font-semibold mt-0.5 animate-pulse">⚠️ STOK MENIPIS (Min: {{ $prod->stock_min_threshold }})</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-400 text-xs">{{ $prod->category->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-200">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center font-bold {{ $isLowStock ? 'text-red-400' : 'text-slate-200' }}">
                                    {{ $prod->stock }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($prod->is_active)
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded">Aktif</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-red-500/10 text-red-400 border border-red-500/20 rounded">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold px-2.5 py-1.5 rounded border border-slate-700 transition-colors">
                                            Edit
                                        </a>
                                        @if($prod->is_active)
                                            <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs bg-red-950/20 hover:bg-red-950 border border-red-500/20 hover:border-red-500/50 text-red-400 font-semibold px-2.5 py-1.5 rounded transition-all">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/20">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Import Excel Modal -->
<div id="import-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm transition-all duration-300">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 space-y-6 shadow-xl relative animate-in fade-in zoom-in-95 duration-200">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-outfit font-extrabold text-lg text-slate-100">Import Sparepart via Excel</h3>
            <button id="btn-close-import-x" class="text-slate-400 hover:text-slate-200 text-lg">
                &times;
            </button>
        </div>

        <div class="space-y-4">
            <p class="text-xs text-slate-400 leading-relaxed">
                Gunakan fitur ini untuk menambah atau memperbarui data sparepart secara massal. Unduh template di bawah, isi kolom data produk sesuai aturan, lalu unggah kembali filenya.
            </p>

            <!-- Download Template Link -->
            <a href="{{ route('admin.products.download-template') }}" 
                class="flex items-center gap-2 text-xs text-indigo-400 hover:text-indigo-300 font-semibold border border-indigo-500/20 hover:border-indigo-500/50 bg-indigo-500/5 px-4 py-3 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Unduh Format Template Excel (.xlsx)</span>
            </a>

            <!-- Form Upload -->
            <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" class="space-y-5 pt-2">
                @csrf
                <div class="space-y-2">
                    <label for="excel_file" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Pilih File Excel</label>
                    <input type="file" name="file" id="excel_file" required accept=".xlsx,.xls,.csv"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-xs text-slate-100 outline-none file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-500/10 file:text-indigo-400 hover:file:bg-indigo-500/20 transition-all">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" id="btn-close-import"
                        class="px-5 py-2.5 bg-slate-950 border border-slate-800 hover:bg-slate-800 text-slate-400 font-semibold rounded-xl text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold rounded-xl text-xs shadow-md transition-all">
                        Unggah & Proses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('import-modal');
        const btnOpen = document.getElementById('btn-open-import');
        const btnClose = document.getElementById('btn-close-import');
        const btnCloseX = document.getElementById('btn-close-import-x');

        if (btnOpen && modal) {
            btnOpen.addEventListener('click', function() {
                modal.classList.remove('hidden');
            });
        }

        const closeModal = function() {
            if (modal) {
                modal.classList.add('hidden');
            }
        };

        if (btnClose) btnClose.addEventListener('click', closeModal);
        if (btnCloseX) btnCloseX.addEventListener('click', closeModal);

        // Close when clicking outside modal box
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }
    });
</script>
@endsection
