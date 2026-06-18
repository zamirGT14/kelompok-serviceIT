@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Kelola Tiket Konsultasi</h1>
        <p class="text-sm text-slate-400 mt-1">Pantau konsultasi dari pelanggan dan tugaskan teknisi yang sesuai</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filters -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-md">
        <form action="{{ route('admin.consultations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all placeholder-slate-700"
                    placeholder="No Tiket, Judul, Pelanggan...">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status</label>
                <select name="status" id="status"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div>
                <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Prioritas</label>
                <select name="priority" id="priority"
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                    <option value="">Semua Prioritas</option>
                    <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.consultations.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-sm transition-colors border border-slate-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Consultations Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden">
        @if($consultations->isEmpty())
            <div class="text-center py-20">
                <p class="text-slate-500 text-sm">Tidak ditemukan data konsultasi.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No Tiket</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Judul / Perangkat</th>
                            <th class="px-6 py-4 text-center">Prioritas</th>
                            <th class="px-6 py-4">Teknisi Ditugaskan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal Dibuat</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($consultations as $consultation)
                            <tr class="hover:bg-slate-850/30 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-200">
                                    {{ $consultation->consultation_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-200">{{ $consultation->customer->name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $consultation->customer->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-200">{{ Str::limit($consultation->title, 40) }}</div>
                                    <div class="text-xs text-slate-400">{{ $consultation->device_category ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($consultation->priority === 'urgent')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-red-500/10 text-red-400 border border-red-500/20 rounded">
                                            URGENT
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded">
                                            NORMAL
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($consultation->technician)
                                        <div class="font-bold text-slate-200">{{ $consultation->technician->name }}</div>
                                        <div class="text-[10px] text-slate-500">Teknisi</div>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded">
                                            Belum Ditugaskan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statuses = [
                                            'open' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                                            'in_progress' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                                            'resolved' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                            'closed' => 'bg-slate-800 text-slate-400 border border-slate-700',
                                        ];
                                        $statusClass = $statuses[$consultation->status] ?? 'bg-slate-850 text-slate-400';
                                    @endphp
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $consultation->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $consultation->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.consultations.show', $consultation->id) }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-3 py-1.5 rounded-lg border border-slate-700 transition-colors">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($consultations->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $consultations->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
