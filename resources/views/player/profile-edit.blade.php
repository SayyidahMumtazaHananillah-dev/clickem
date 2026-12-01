@extends('layouts.app')
@section('title', "Edit Profile — Click'em!")

@section('content')
@php
    $existingLinks = old('social_urls')
        ? collect(old('social_urls'))->map(fn ($u, $i) => ['label' => old("social_labels.$i", 'Link'), 'url' => $u])->values()->toArray()
        : ($user->social_links ?? []);
    if (empty($existingLinks)) {
        $existingLinks = [['label' => '', 'url' => '']];
    }
@endphp

<div class="max-w-3xl mx-auto space-y-6 pb-10"
     x-data="{
         links: @js($existingLinks),
         addLink() { this.links.push({ label: '', url: '' }); },
         removeLink(idx) { this.links.splice(idx, 1); }
     }">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Edit Profile</h1>
            <p class="text-sm text-slate-400 mt-0.5">Sesuaikan tampilan profil publik, banner, foto profil, tautan sosmed, dan keamanan akun.</p>
        </div>
        <a href="{{ route('player.profile') }}"
           class="px-4 py-2 rounded-xl border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition shrink-0">
            &larr; Kembali ke Profile
        </a>
    </div>

    <form action="{{ route('player.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Media: Banner & Avatar -->
        <div class="space-y-4 pb-6 border-b border-slate-800/80">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Visual Profil</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs text-slate-400 mb-2">Foto Profil (Avatar)</label>
                    <input type="file" name="avatar" accept="image/*"
                           class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer">
                    <p class="text-[11px] text-slate-500 mt-1">Maksimal 2MB (JPG/PNG/WebP).</p>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-2">Gambar Banner Profil</label>
                    <input type="file" name="banner" accept="image/*"
                           class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer">
                    <p class="text-[11px] text-slate-500 mt-1">Rekomendasi rasio lebar (maks 4MB).</p>
                </div>
            </div>
        </div>

        <!-- Identitas -->
        <div class="space-y-4 pb-6 border-b border-slate-800/80">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Identitas &amp; Status</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Display Name</label>
                    <input type="text" name="display_name" value="{{ old('display_name', $user->display_name) }}"
                           placeholder="Nama tampilan kamu"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Email Terdaftar</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Status Kehadiran</label>
                    <select name="presence_status"
                            class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                        <option value="online" @selected(old('presence_status', $user->presence_status) === 'online')>Online</option>
                        <option value="offline" @selected(old('presence_status', $user->presence_status) === 'offline')>Offline</option>
                        @if($user->playing_game_id)
                            <option value="playing" @selected(old('presence_status', $user->presence_status) === 'playing')>Playing ({{ $user->playingGame?->title }})</option>
                        @endif
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Bio Singkat</label>
                <textarea name="bio" rows="3" placeholder="Ceritakan sedikit tentang game favoritmu..."
                          class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('bio', $user->bio) }}</textarea>
            </div>
        </div>

        <!-- Tautan Sosmed -->
        <div class="space-y-4 pb-6 border-b border-slate-800/80">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Tautan Sosial Media</h2>
                <button type="button" @click="addLink()"
                        class="text-xs font-semibold text-blue-400 hover:text-blue-300">
                    + Tambah Link Sosmed
                </button>
            </div>

            <div class="space-y-2.5">
                <template x-for="(link, index) in links" :key="index">
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="social_labels[]" x-model="link.label" placeholder="Platform (misal: Discord, X, YouTube)"
                               class="sm:w-44 rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                        <input type="url" name="social_urls[]" x-model="link.url" placeholder="https://..."
                               class="flex-1 rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                        <button type="button" @click="removeLink(index)" x-show="links.length > 1"
                                class="px-3 py-2 rounded-xl border border-rose-500/40 text-xs text-rose-300 hover:bg-rose-500/10">
                            Hapus
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Keamanan -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Ubah Password (Opsional)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Password Saat Ini</label>
                    <input type="password" name="current_password" placeholder="••••••••••"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Password Baru</label>
                    <input type="password" name="new_password" placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                Simpan Perubahan
            </button>
            <a href="{{ route('player.profile') }}" class="px-4 py-2.5 text-sm text-slate-400 hover:text-white">Batal</a>
        </div>
    </form>
</div>
@endsection
