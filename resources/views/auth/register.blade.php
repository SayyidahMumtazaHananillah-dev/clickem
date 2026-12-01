@extends('layouts.app')
@section('title', "Daftar Akun — Click'em!")
@section('hide_chrome', true)

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-6">
    <div class="w-full max-w-5xl rounded-3xl border border-slate-800/90 bg-[#0d1425]/95 backdrop-blur-xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Visual Panel -->
        <div class="lg:col-span-5 relative min-h-[240px] lg:min-h-[540px] p-6 flex flex-col justify-between overflow-hidden"
             style="background-image: linear-gradient(180deg, rgba(6,10,22,0.25) 0%, rgba(6,10,22,0.85) 100%), url('{{ asset('images/aura-bg.jpg') }}'); background-size: cover; background-position: center;">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/30">
                        <svg class="w-4 h-4 text-white fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    <span class="font-bold text-lg tracking-tight text-white">Click'em!</span>
                </a>

                <a href="{{ route('home') }}"
                   class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/15 text-xs font-medium text-white transition">
                    Kembali ke web &rarr;
                </a>
            </div>

            <div class="space-y-3 pt-12">
                <h2 class="text-2xl font-bold text-white leading-snug">
                    Mulai Koleksi Game,<br>Bangun Library Kamu.
                </h2>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-1 rounded-full bg-white/40"></span>
                    <span class="w-6 h-1 rounded-full bg-white"></span>
                    <span class="w-2 h-1 rounded-full bg-white/40"></span>
                </div>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center space-y-6" x-data="{ showPw: false }">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Buat akun baru</h1>
                <p class="text-sm text-slate-400 mt-1.5">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-blue-400 hover:underline font-medium">Masuk di sini</a>
                </p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required autofocus
                           placeholder="rakaplayer"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
                    <div class="relative">
                        <input :type="showPw ? 'text' : 'password'" name="password" required minlength="8"
                               placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl bg-[#080d1a] border border-slate-700/80 pl-4 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
                        <button type="button" @click="showPw = !showPw"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs">
                            <span x-text="showPw ? 'Tutup' : 'Lihat'"></span>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20 mt-2">
                    Buat Akun &amp; Masuk
                </button>
            </form>

            <p class="text-xs text-slate-500">
                Ingin merilis game sendiri? Setelah masuk, kamu dapat mengajukan akses <span class="text-slate-300">Creator Studio</span> dari halaman Profil Akun.
            </p>
        </div>
    </div>
</div>
@endsection
