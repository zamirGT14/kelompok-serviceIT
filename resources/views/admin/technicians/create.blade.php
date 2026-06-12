@extends('layouts.admin')

@section('content')
@php
    $isEdit = isset($technician);
@endphp
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">
            {{ $isEdit ? 'Edit Data Teknisi' : 'Daftarkan Teknisi Baru' }}
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            {{ $isEdit ? 'Ubah informasi detail, keahlian khusus, dan status ketersediaan teknisi' : 'Lengkapi formulir di bawah ini untuk membuat akun teknisi baru' }}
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

    <form action="{{ $isEdit ? route('admin.technicians.update', $technician->id) : route('admin.technicians.store') }}" method="POST" class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Contact & Auth Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Kontak & Akun</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $technician->name ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Nama Lengkap Teknisi">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $technician->phone ?? '') }}"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Contoh: 08123456789">
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $technician->email ?? '') }}" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="nama@email.com">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Password {{ $isEdit ? '(Biarkan kosong jika tidak diubah)' : '' }}
                    </label>
                    <input type="password" name="password" id="password" {{ $isEdit ? '' : 'required' }}
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" {{ $isEdit ? '' : 'required' }}
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                        placeholder="Ketik ulang password">
                </div>
            </div>
        </div>

        <!-- Professional Profile -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Profil Profesional & Keahlian</h2>

            @if($isEdit)
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Ketersediaan</label>
                    <select name="status" id="status" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                        <option value="available" {{ old('status', $technician->technicianProfile->status ?? '') === 'available' ? 'selected' : '' }}>AVAILABLE (Siap Menerima Tugas)</option>
                        <option value="busy" {{ old('status', $technician->technicianProfile->status ?? '') === 'busy' ? 'selected' : '' }}>BUSY (Sedang Mengerjakan Perbaikan)</option>
                        <option value="off" {{ old('status', $technician->technicianProfile->status ?? '') === 'off' ? 'selected' : '' }}>OFF (Offline / Libur)</option>
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Spesialisasi Keahlian (Pilih beberapa)</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @php
                        $specs = ['laptop', 'pc', 'printer', 'smartphone', 'networking', 'other'];
                        $currentSpecs = old('specializations', $technician->technicianProfile->specializations ?? []);
                        if (is_string($currentSpecs)) {
                            $currentSpecs = [$currentSpecs];
                        } elseif (!is_array($currentSpecs)) {
                            $currentSpecs = [];
                        }
                    @endphp
                    @foreach($specs as $spec)
                        <label class="flex items-center bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 cursor-pointer select-none hover:border-indigo-500 transition-colors">
                            <input type="checkbox" name="specializations[]" value="{{ $spec }}" class="mr-2.5 text-indigo-500 focus:ring-0 rounded"
                                {{ in_array($spec, $currentSpecs) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-200 capitalize">{{ $spec }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Bio / Keterangan Singkat</label>
                <textarea name="bio" id="bio" rows="4"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="Tuliskan pengalaman kerja atau sertifikasi keahlian teknisi...">{{ old('bio', $technician->technicianProfile->bio ?? '') }}</textarea>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.technicians.index') }}" class="px-6 py-3 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-850 transition-colors">
                Batal
            </a>
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                {{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Teknisi' }}
            </button>
        </div>
    </form>
</div>
@endsection
