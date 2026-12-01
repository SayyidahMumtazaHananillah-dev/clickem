@extends('layouts.app')
@section('title', "Ulasan & Laporan — Click'em! Studio")

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('creator.dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Dashboard</a>
        <a href="{{ route('creator.games.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Upload Game</a>
        <a href="{{ route('creator.games.special') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#fa5c5c]/40 bg-[#fa5c5c]/10 text-[#ff8585] hover:bg-[#fa5c5c]/20 transition">Game Khusus (Itch.io)</a>
        <a href="{{ route('creator.profile') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Profil Studio</a>
        <a href="{{ route('creator.reports') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-blue-500/50 bg-blue-600/20 text-blue-300">Ulasan &amp; Laporan</a>
        <a href="{{ route('creator.transactions') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Transaksi</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Ulasan pada Game {{ $creator->studio_name }}</h2>
            @if($reviews->isEmpty())
                <p class="text-sm text-slate-500">Belum ada ulasan pada game Anda.</p>
            @else
                <div class="space-y-3">
                    @foreach($reviews as $rev)
                    <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-4 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="text-xs text-slate-400">
                                <span class="font-semibold text-white">{{ '@' . $rev->user->username }}</span>
                                pada <span class="text-blue-400">{{ $rev->game->title }}</span>
                                &bull; <span class="text-sky-400">{{ $rev->rating }}/5</span>
                            </div>
                            <p class="text-sm text-slate-300">{{ $rev->comment }}</p>
                        </div>
                        <button type="button"
                                @click="openReport('review', {{ $rev->id_review }}, '@{{ $rev->user->username }} ({{ $rev->rating }}/5): {{ addslashes($rev->comment) }}')"
                                class="shrink-0 px-3 py-1.5 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-medium text-rose-300 transition">
                            Laporkan
                        </button>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Status Laporan Terkirim</h2>
            @if($myReports->isEmpty())
                <p class="text-sm text-slate-500">Anda belum mengirim laporan apa pun.</p>
            @else
                <div class="space-y-3">
                    @foreach($myReports as $rep)
                    <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-3.5 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="uppercase font-semibold text-slate-400">{{ $rep->target_type }} #{{ $rep->target_id }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border
                                {{ $rep->status === 'resolved' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : ($rep->status === 'pending' ? 'border-amber-500/40 bg-amber-500/10 text-amber-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300') }}">
                                {{ $rep->status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-300">{{ $rep->reason }}</p>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
