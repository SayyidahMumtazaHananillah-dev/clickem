@extends('layouts.app')
@section('title', "Dashboard Creator — Click'em! Studio")

@section('content')
<div class="space-y-6">
    <!-- Studio Subnav -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('creator.dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-blue-500/50 bg-blue-600/20 text-blue-300">Dashboard</a>
            <a href="{{ route('creator.games.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Upload Game</a>
            <a href="{{ route('creator.games.special') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#fa5c5c]/40 bg-[#fa5c5c]/10 text-[#ff8585] hover:bg-[#fa5c5c]/20 transition">Game Khusus (Itch.io)</a>
            <a href="{{ route('creator.profile') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Profil Studio</a>
            <a href="{{ route('creator.reports') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Ulasan &amp; Laporan</a>
            <a href="{{ route('creator.transactions') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Transaksi</a>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('creator.games.special') }}"
               class="px-4 py-2 rounded-xl bg-[#fa5c5c] hover:bg-[#ff6f6f] text-xs font-semibold text-white transition shadow-lg shadow-[#fa5c5c]/20">
                + Game Itch.io
            </a>
            <a href="{{ route('creator.games.create') }}"
               class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white transition shadow-lg shadow-blue-600/20">
                + Upload Game Baru
            </a>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <h1 class="text-2xl font-extrabold text-white">Dashboard Creator &mdash; {{ $creator->studio_name }}</h1>
    </div>

    <!-- Stats Cards (Creator 01) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6">
            <div class="text-2xl font-extrabold text-white">{{ number_format($totalViews, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Total View Halaman</div>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6">
            <div class="text-2xl font-extrabold text-blue-400">{{ number_format($totalClaims, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Total Klaim &amp; Penjualan</div>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6">
            <div class="text-2xl font-extrabold text-emerald-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Total Pendapatan (PAID)</div>
        </div>
    </div>

    <!-- Daftar Game Milik Kreator -->
    <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
        <h2 class="text-base font-bold text-white">Daftar Game Milik Kreator</h2>

        @if($games->isEmpty())
            <p class="text-sm text-slate-400 py-6 text-center">Belum ada game. Klik "+ Upload Game Baru" untuk merilis game pertamamu!</p>
        @else
            <div class="space-y-3">
                @foreach($games as $game)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('games.show', $game->slug) }}" class="font-semibold text-sm text-white hover:text-blue-400 transition">
                            {{ $game->title }}
                        </a>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $game->category->name }} &bull; {{ number_format($game->view_count) }} views &bull; {{ $game->library_count }} klaim
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xs font-semibold text-blue-400 mr-1">
                            @if($game->is_free)
                                GRATIS ({{ $game->library_count }} Klaim)
                            @else
                                Rp {{ number_format($game->revenue ?? 0, 0, ',', '.') }}
                            @endif
                        </span>

                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border
                            {{ $game->visibility === 'published' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-300' }}">
                            VIS: {{ $game->visibility }}
                        </span>

                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border
                            {{ $game->moderation === 'approved' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300' }}">
                            MOD: {{ $game->moderation }}
                        </span>

                        <a href="{{ route('creator.games.edit', $game->id_game) }}"
                           class="px-3 py-1 rounded-lg border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition">
                            Edit Game
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
