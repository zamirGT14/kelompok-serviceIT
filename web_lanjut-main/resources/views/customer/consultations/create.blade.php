@extends('layouts.customer')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Buat Tiket Konsultasi Baru</h1>
        <p class="text-sm text-slate-400 mt-1">Ajukan pertanyaan atau diskusikan permasalahan IT Anda langsung dengan teknisi kami.</p>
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

    <form action="{{ route('customer.consultations.store') }}" method="POST" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-6">
        @csrf

        <div>
            <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Subjek / Judul Konsultasi</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required autofocus
                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                placeholder="Contoh: Laptop mati total setelah terkena tumpahan air">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="device_category" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kategori Perangkat</label>
                <select name="device_category" id="device_category" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                    <option value="">-- Pilih Kategori Perangkat --</option>
                    <option value="Laptop" {{ old('device_category') === 'Laptop' ? 'selected' : '' }}>Laptop</option>
                    <option value="Personal Computer (PC)" {{ old('device_category') === 'Personal Computer (PC)' ? 'selected' : '' }}>Personal Computer (PC)</option>
                    <option value="Printer" {{ old('device_category') === 'Printer' ? 'selected' : '' }}>Printer</option>
                    <option value="Networking (Router/WiFi)" {{ old('device_category') === 'Networking (Router/WiFi)' ? 'selected' : '' }}>Networking (Router/WiFi)</option>
                    <option value="Smartphone" {{ old('device_category') === 'Smartphone' ? 'selected' : '' }}>Smartphone</option>
                    <option value="Lainnya" {{ old('device_category') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div>
                <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Prioritas</label>
                <select name="priority" id="priority" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all">
                    <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal (Respon standar)</option>
                    <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent (Butuh respon cepat)</option>
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Detail Permasalahan</label>
            <textarea name="description" id="description" rows="5" required
                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                placeholder="Ceritakan kronologi kerusakan perangkat Anda secara mendetail agar teknisi kami dapat menganalisa secara awal.">{{ old('description') }}</textarea>
        </div>

        <div class="flex justify-end gap-4 border-t border-slate-800 pt-6">
            <a href="{{ route('customer.consultations.index') }}" class="px-6 py-3 bg-slate-900 border border-slate-800 text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-850 transition-colors">
                Batal
            </a>
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Kirim Tiket Konsultasi
            </button>
        </div>
    </form>
</div>
@endsection
