@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Message Thread (Left side - 2 cols) -->
    <div class="md:col-span-2 flex flex-col bg-slate-900 border border-slate-800 rounded-2xl shadow-md overflow-hidden min-h-[500px]">
        <!-- Thread Header -->
        <div class="bg-slate-950 p-4 border-b border-slate-800 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full {{ $consultation->status === 'closed' ? 'bg-slate-600' : 'bg-emerald-500 animate-pulse' }}"></span>
                <h2 class="font-outfit font-bold text-slate-100 text-sm">Thread Diskusi</h2>
            </div>
            <span class="text-xs text-slate-500 font-semibold">{{ $consultation->messages->count() }} Pesan</span>
        </div>

        <!-- Messages Area -->
        <div class="flex-grow p-6 overflow-y-auto space-y-4 max-h-[400px]">
            <!-- Original Description -->
            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2">
                <div class="flex justify-between items-center text-xs text-slate-500">
                    <span class="font-semibold text-slate-400">{{ $consultation->customer->name }} (Pembuat Tiket)</span>
                    <span>{{ $consultation->created_at->format('d M Y H:i') }} WIB</span>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">{{ $consultation->description }}</p>
            </div>

            @if($consultation->messages->isEmpty())
                <div class="text-center py-10 text-slate-500 text-xs">
                    <span>Belum ada balasan pesan. Silakan tunggu respon dari teknisi kami.</span>
                </div>
            @else
                @foreach($consultation->messages as $msg)
                    @php
                        $isMe = $msg->sender_id === auth()->id();
                    @endphp
                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-4 py-3 space-y-1 {{ $isMe ? 'bg-indigo-600 text-slate-100' : 'bg-slate-950 border border-slate-850 text-slate-300' }}">
                            <div class="flex justify-between items-center gap-4 text-[10px] text-slate-400">
                                <span class="font-bold {{ $isMe ? 'text-indigo-200' : 'text-indigo-400' }}">{{ $msg->sender->name }}</span>
                                <span>{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                            <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                            @if($msg->attachment_path)
                                <div class="mt-2 rounded-lg overflow-hidden border border-slate-800/20">
                                    <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="block text-xs font-semibold underline text-indigo-300 hover:text-indigo-100">
                                        📎 Lihat Lampiran Gambar
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Reply Message Input -->
        @if($consultation->status !== 'closed')
            <div class="bg-slate-950 p-4 border-t border-slate-800">
                <form action="{{ route('customer.consultations.message', $consultation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="flex gap-2">
                        <textarea name="message" rows="2" required
                            class="w-full bg-slate-900 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2 text-sm text-slate-100 outline-none placeholder-slate-700 resize-none"
                            placeholder="Ketik balasan pesan Anda di sini..."></textarea>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <label class="cursor-pointer text-xs font-semibold text-slate-400 hover:text-slate-200 flex items-center gap-1.5 bg-slate-900 border border-slate-800 px-3 py-1.5 rounded-lg transition-colors">
                                <span>📷</span>
                                <span>Lampirkan Foto</span>
                                <input type="file" name="attachment" accept="image/*" class="hidden">
                            </label>
                        </div>
                        <button type="submit" 
                            class="bg-indigo-500 hover:bg-indigo-600 text-slate-950 font-bold px-5 py-2 rounded-xl text-xs shadow-md transition-colors">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="bg-slate-950 p-4 border-t border-slate-800 text-center text-xs text-slate-500 font-semibold italic">
                Tiket ini telah ditutup. Anda tidak dapat mengirim pesan lagi.
            </div>
        @endif
    </div>

    <!-- Ticket Sidebar Details (Right side - 1 col) -->
    <div class="space-y-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Informasi Tiket</h2>
            
            <div class="space-y-3 text-sm">
                <div>
                    <span class="text-slate-500 block text-xs">Nomor Tiket</span>
                    <span class="text-slate-200 font-mono font-semibold">{{ $consultation->consultation_number }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block text-xs">Subjek</span>
                    <span class="text-slate-200 font-semibold">{{ $consultation->title }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block text-xs">Perangkat</span>
                    <span class="text-slate-200 font-semibold">{{ $consultation->device_category }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block text-xs">Prioritas</span>
                    <span class="text-slate-200 font-semibold capitalize">{{ $consultation->priority }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block text-xs">Status</span>
                    @php
                        $statuses = [
                            'open' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                            'assigned' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                            'in_progress' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
                            'closed' => 'bg-slate-800 text-slate-500 border border-slate-700',
                        ];
                        $color = $statuses[$consultation->status] ?? 'bg-slate-850 text-slate-400';
                    @endphp
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full inline-block mt-1 {{ $color }}">
                        {{ strtoupper($consultation->status) }}
                    </span>
                </div>
            </div>

            <!-- Close ticket action -->
            @if($consultation->status !== 'closed')
                <div class="pt-4 border-t border-slate-800">
                    <form action="{{ route('customer.consultations.close', $consultation->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menutup tiket konsultasi ini? Tiket yang sudah ditutup tidak bisa dibuka kembali.')">
                        @csrf
                        <button type="submit" 
                            class="w-full bg-slate-850 border border-slate-800 text-slate-400 hover:text-red-400 hover:border-red-500/30 font-bold py-2 rounded-xl text-xs transition-colors">
                            Tutup Konsultasi
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Assigned Technician -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
            <h2 class="font-outfit font-bold text-lg text-slate-100 border-b border-slate-800 pb-3">Teknisi Pendamping</h2>
            
            @if($consultation->technician)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-850 border border-slate-800 flex items-center justify-center font-bold text-indigo-400">
                        {{ substr($consultation->technician->name, 0, 2) }}
                    </div>
                    <div>
                        <span class="text-slate-200 font-semibold block text-sm">{{ $consultation->technician->name }}</span>
                        <span class="text-xs text-slate-500 block">Teknisi Ahli</span>
                    </div>
                </div>
            @else
                <p class="text-xs text-slate-500 leading-relaxed">Tiket Anda sedang dianalisa oleh tim admin untuk diarahkan ke teknisi yang tepat.</p>
            @endif
        </div>
    </div>
</div>
@endsection
