@extends('layouts.app')
@section('title', "Profil Studio — Click'em! Studio")

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('creator.dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Dashboard</a>
        <a href="{{ route('creator.games.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Upload Game</a>
        <a href="{{ route('creator.games.special') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#fa5c5c]/40 bg-[#fa5c5c]/10 text-[#ff8585] hover:bg-[#fa5c5c]/20 transition">Game Khusus (Itch.io)</a>
        <a href="{{ route('creator.profile') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-blue-500/50 bg-blue-600/20 text-blue-300">Profil Studio</a>
        <a href="{{ route('creator.reports') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Ulasan &amp; Laporan</a>
        <a href="{{ route('creator.transactions') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Transaksi</a>
    </div>

    <div class="max-w-2xl rounded-2xl border border-slate-800 bg-[#0f172a] p-7 space-y-5">
        <div>
            <h1 class="text-xl font-extrabold text-white">Profil Studio Kreator</h1>
            <p class="text-xs text-slate-400 mt-1">Informasi ini tampil di halaman publik studio dan kartu kreator pada setiap game Anda.</p>
        </div>

        <form action="{{ route('creator.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Nama Studio</label>
                <input type="text" name="studio_name" value="{{ old('studio_name', $creator->studio_name) }}" required
                       class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Social / Website Link (social_link)</label>
                <input type="text" name="social_link" value="{{ old('social_link', $creator->social_link) }}"
                       placeholder="https://studio-kamu.id | @studio_kamu"
                       class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">URL Avatar Studio (avatar_url)</label>
                <input type="text" name="avatar_url" value="{{ old('avatar_url', $creator->avatar_url) }}"
                       placeholder="https://cdn.clickem.id/avatars/studio-logo.png"
                       class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Bio Studio (bio)</label>
                <textarea name="bio" rows="4"
                          class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('bio', $creator->bio) }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition">
                    Simpan Profil Studio
                </button>
                <a href="{{ route('creators.show', $creator->id_creator) }}" class="text-xs text-blue-400 hover:underline">
                    Lihat Halaman Publik Studio &rarr;
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
