@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
        <h1 class="font-outfit font-extrabold text-2xl text-slate-100">Pengaturan Sistem</h1>
        <p class="text-sm text-slate-400 mt-1">Konfigurasi variabel bisnis, biaya kunjungan, SLA tanggapan, dan integrasi WhatsApp</p>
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

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        
        @foreach($settings as $group => $groupSettings)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md space-y-4">
                <h2 class="font-outfit font-bold text-lg text-indigo-400 border-b border-slate-800 pb-3 capitalize">
                    Pengaturan {{ str_replace('_', ' ', $group) }}
                </h2>

                <div class="space-y-4">
                    @foreach($groupSettings as $setting)
                        <div>
                            <label for="settings[{{ $setting->key }}]" class="block text-xs font-semibold text-slate-400 mb-1.5">
                                {{ strtoupper(str_replace('_', ' ', $setting->key)) }}
                            </label>
                            
                            @if($setting->type === 'textarea')
                                <textarea name="settings[{{ $setting->key }}]" id="settings[{{ $setting->key }}]" rows="3"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all placeholder-slate-700">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                            @else
                                <input type="text" name="settings[{{ $setting->key }}]" id="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}"
                                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-slate-100 outline-none transition-all">
                            @endif
                            
                            @if($setting->description)
                                <span class="text-[10px] text-slate-500 mt-1 block">{{ $setting->description }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-end pt-2">
            <button type="submit" 
                class="bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold px-8 py-3.5 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
