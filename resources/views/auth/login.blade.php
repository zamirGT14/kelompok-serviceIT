@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center items-center py-6">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-slate-950/50">
        <div class="text-center mb-8">
            <h2 class="font-outfit font-extrabold text-3xl tracking-tight bg-gradient-to-r from-indigo-400 to-cyan-300 bg-clip-text text-transparent mb-2">Selamat Datang Kembali</h2>
            <p class="text-sm text-slate-400">Silakan login untuk mengakses layanan IT Service</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-950/50 border border-red-500/50 rounded-xl p-4 text-sm text-red-200">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-950/50 border border-emerald-500/50 rounded-xl p-4 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-600"
                    placeholder="nama@email.com">
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Password</label>
                </div>
                <input type="password" name="password" id="password" required
                    class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl px-4 py-3 text-sm text-slate-100 outline-none transition-all placeholder-slate-600"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" 
                        class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-slate-900">
                    <label for="remember" class="ml-2 text-sm text-slate-400 select-none">Ingat saya</label>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-slate-950 font-bold py-3.5 rounded-xl text-sm shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.01]">
                Masuk Ke Akun
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-800 text-center">
            <p class="text-sm text-slate-400">Belum memiliki akun? 
                <a href="{{ route('register') }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
