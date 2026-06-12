@extends('layouts.customer')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Profil Saya</h1>
        <p class="text-sm text-slate-400 mt-1">Kelola informasi kontak dan alamat pengiriman default Anda</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Basic Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Kontak</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email (Tidak Dapat Diubah)</label>
                <input type="email" name="email" id="email" value="{{ $user->email }}" readonly
                    class="w-full bg-slate-950/50 border border-slate-850 rounded-xl px-4 py-3 text-sm text-slate-500 outline-none cursor-not-allowed">
            </div>
        </div>

        <!-- Address Info -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-5">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Alamat Pengiriman / Kunjungan</h2>

            <div>
                <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Jalan</label>
                <textarea name="address" id="address" rows="3" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan">{{ old('address', $user->customerProfile->address ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="district" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kecamatan</label>
                    <input type="text" name="district" id="district" value="{{ old('district', $user->customerProfile->district ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="city" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kota / Kabupaten</label>
                    <input type="text" name="city" id="city" value="{{ old('city', $user->customerProfile->city ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>

                <div>
                    <label for="postal_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kode Pos</label>
                    <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->customerProfile->postal_code ?? '') }}" required
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>
</div>
@endsection
