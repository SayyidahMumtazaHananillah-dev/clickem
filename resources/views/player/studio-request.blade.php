@extends('layouts.app')
@section('title', "Ajukan Creator Studio — Click'em!")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Pengajuan Creator Studio</h1>
            <p class="text-sm text-slate-400 mt-1">Daftarkan studio indie kamu untuk mulai mempublikasikan game di Click'em!.</p>
        </div>
        <a href="{{ route('player.profile') }}"
           class="px-4 py-2 rounded-xl border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition shrink-0">
            &larr; Kembali ke Profile
        </a>
    </div>

    <!-- Alur 3 Langkah -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-4 space-y-1">
            <div class="text-xs font-bold text-blue-400">1. Lengkapi Profil Studio</div>
            <p class="text-xs text-slate-400">Masukkan nama studio, bio, dan tautan sosial/website kamu.</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-4 space-y-1">
            <div class="text-xs font-bold text-amber-400">2. Verifikasi Admin</div>
            <p class="text-xs text-slate-400">Tim Admin akan meninjau dan menyetujui pengajuan studio kamu.</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-4 space-y-1">
            <div class="text-xs font-bold text-emerald-400">3. Akses Creator Studio</div>
            <p class="text-xs text-slate-400">Menu Creator Studio otomatis muncul di navbar atas setelah disetujui.</p>
        </div>
    </div>

    <!-- Form / Status -->
    <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-7 space-y-5">
        @if($user->creator)
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-white">Status Pengajuan Kamu</h2>
                <span class="px-3 py-1 rounded-lg border border-amber-500/40 bg-amber-500/10 text-amber-300 text-xs font-bold uppercase">
                    Menunggu Persetujuan Admin
                </span>
            </div>

            <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-5 space-y-2 text-sm">
                <div><span class="text-slate-400">Nama Studio:</span> <strong class="text-white">{{ $user->creator->studio_name }}</strong></div>
                @if($user->creator->social_link)
                    <div><span class="text-slate-400">Tautan:</span> <span class="text-blue-400">{{ $user->creator->social_link }}</span></div>
                @endif
                @if($user->creator->bio)
                    <div><span class="text-slate-400">Bio:</span> <span class="text-slate-300">{{ $user->creator->bio }}</span></div>
                @endif
            </div>
        @else
            <h2 class="text-lg font-bold text-white">Formulir Pengajuan Studio</h2>
            <form action="{{ route('player.studio.request') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Nama Studio <span class="text-rose-400">*</span></label>
                    <input type="text" name="studio_name" value="{{ old('studio_name') }}" required
                           placeholder="Contoh: Karsa Indie Studio"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Website / Sosial Media (Opsional)</label>
                    <input type="text" name="social_link" value="{{ old('social_link') }}"
                           placeholder="https://studio.id atau @studio_indie"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Bio Singkat Studio</label>
                    <textarea name="bio" rows="4"
                              placeholder="Ceritakan fokus game yang ingin kamu buat di Click'em!..."
                              class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('bio') }}</textarea>
                </div>

                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                    Kirim Pengajuan Creator Studio
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
