@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex justify-between items-center bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.consultations.index') }}" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 hover:bg-slate-700 transition-colors text-slate-300">
                ←
            </a>
            <div>
                <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Detail Konsultasi</h1>
                <p class="text-sm text-slate-400 mt-1 font-mono">No Tiket: {{ $consultation->consultation_number }}</p>
            </div>
        </div>
        <div>
            @php
                $statuses = [
                    'open' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                    'in_progress' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                    'resolved' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                    'closed' => 'bg-slate-800 text-slate-400 border border-slate-700',
                ];
                $statusClass = $statuses[$consultation->status] ?? 'bg-slate-850 text-slate-400';
            @endphp
            <span class="px-4 py-1.5 rounded-xl border font-bold text-sm uppercase {{ $statusClass }}">
                {{ str_replace('_', ' ', $consultation->status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Message Thread (Left side - 2 cols) -->
        <div class="lg:col-span-2 flex flex-col bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden min-h-[500px]">
            <!-- Thread Header -->
            <div class="bg-slate-950 p-4 border-b border-slate-800 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h2 class="font-outfit font-bold text-slate-100 text-sm">Thread Diskusi Pelanggan & Teknisi</h2>
                </div>
                <span class="text-xs text-slate-500 font-semibold">{{ $consultation->messages->count() }} Pesan</span>
            </div>

            <!-- Messages Area -->
            <div class="flex-grow p-6 overflow-y-auto space-y-4 max-h-[500px]">
                <!-- Original Description -->
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2">
                    <div class="flex justify-between items-center text-xs text-slate-500">
                        <span class="font-bold text-indigo-400">{{ $consultation->customer->name }} (Pembuat Tiket)</span>
                        <span>{{ $consultation->created_at->format('d M Y H:i') }} WIB</span>
                    </div>
                    <h3 class="font-bold text-slate-200 text-sm">{{ $consultation->title }}</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">{{ $consultation->description }}</p>
                    <div class="pt-2 border-t border-slate-900 flex justify-between text-xs text-slate-500">
                        <span>Kategori: {{ $consultation->device_category ?? '-' }}</span>
                        <span class="capitalize font-bold text-indigo-400">Prioritas: {{ $consultation->priority }}</span>
                    </div>
                </div>

                @if($consultation->messages->isEmpty())
                    <div class="text-center py-10 text-slate-500 text-xs">
                        <span>Belum ada balasan pesan dari pelanggan atau teknisi.</span>
                    </div>
                @else
                    @foreach($consultation->messages as $msg)
                        @php
                            $isCustomer = $msg->sender_id === $consultation->customer_id;
                        @endphp
                        <div class="flex {{ $isCustomer ? 'justify-start' : 'justify-end' }}">
                            <div class="max-w-[85%] rounded-2xl px-4 py-3 space-y-1 {{ $isCustomer ? 'bg-slate-950 border border-slate-850 text-slate-300' : 'bg-indigo-900/40 border border-indigo-500/20 text-indigo-200' }}">
                                <div class="flex justify-between items-center gap-4 text-[10px] text-slate-500">
                                    <span class="font-bold {{ $isCustomer ? 'text-slate-400' : 'text-indigo-400' }}">
                                        {{ $msg->sender->name }} ({{ $msg->sender->role === 'customer' ? 'Pelanggan' : 'Teknisi' }})
                                    </span>
                                    <span>{{ $msg->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                @if($msg->attachment_path)
                                    <div class="mt-2 rounded-lg overflow-hidden border border-slate-800/20">
                                        <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="block text-xs font-semibold underline text-indigo-400 hover:text-indigo-300">
                                            📎 Lihat Lampiran Gambar
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Right Side - Management Actions -->
        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Pelanggan</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs">Nama Lengkap</span>
                        <span class="text-slate-200 font-semibold">{{ $consultation->customer->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Email</span>
                        <span class="text-slate-200 font-semibold">{{ $consultation->customer->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs">Nomor Telepon</span>
                        <span class="text-slate-200 font-semibold">{{ $consultation->customer->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Assign Technician Form -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Tugaskan Teknisi</h2>
                
                @if($consultation->technician)
                    <div class="p-3 bg-indigo-950/20 border border-indigo-500/20 rounded-xl space-y-2">
                        <div class="text-xs text-indigo-400 font-bold uppercase">Teknisi Saat Ini</div>
                        <div class="font-bold text-slate-200">{{ $consultation->technician->name }}</div>
                        <div class="text-xs text-slate-400">
                            Bio: {{ $consultation->technician->technicianProfile->bio ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-400">
                            Rating: <span class="text-amber-400">★ {{ number_format($consultation->technician->technicianProfile->rating_avg ?? 0.0, 1) }}</span>
                        </div>
                    </div>
                @endif

                @if($consultation->status !== 'closed')
                    <form action="{{ route('admin.consultations.assign', $consultation->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="assigned_technician_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Teknisi</label>
                            <select name="assigned_technician_id" id="assigned_technician_id" required
                                class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                                <option value="">-- Pilih Teknisi --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ $consultation->assigned_technician_id === $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }} 
                                        @if(isset($tech->technicianProfile->specializations) && is_array($tech->technicianProfile->specializations))
                                             ({{ implode(', ', $tech->technicianProfile->specializations) }})
                                        @endif
                                        [★{{ number_format($tech->technicianProfile->rating_avg ?? 0, 1) }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 rounded-xl text-sm transition-colors shadow-md shadow-indigo-500/10">
                            Tugaskan Teknisi
                        </button>
                    </form>
                @else
                    <p class="text-xs text-slate-500 italic">Tiket ditutup, tidak dapat menugaskan teknisi.</p>
                @endif
            </div>

            <!-- Update Status Form -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Update Status Tiket</h2>
                <form action="{{ route('admin.consultations.update-status', $consultation->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Baru</label>
                        <select name="status" id="status" required
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                            <option value="open" {{ $consultation->status === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ $consultation->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved" {{ $consultation->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ $consultation->status === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold py-2.5 rounded-xl text-sm transition-colors border border-slate-700">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
