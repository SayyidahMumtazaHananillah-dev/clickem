@extends('layouts.app')
@section('title', "My Library — Click'em!")
@section('full_bleed', true)

@section('content')
@php
    $gamesJson = $libraries->map(function ($lib) {
        $g = $lib->game;
        return [
            'id' => $g->id_game,
            'title' => $g->title,
            'slug' => $g->slug,
            'studio' => $g->creator->studio_name,
            'creator_id' => $g->creator->id_creator,
            'category' => $g->category->name,
            'description' => $g->description,
            'cover_variant' => $g->cover_variant,
            'cover_url' => $g->cover_url,
            'itch_url' => $g->itch_url,
            'is_free' => $g->is_free,
            'acquired_at' => $lib->acquired_at->format('d M Y'),
            'tags' => $g->tags->pluck('name')->toArray(),
            'game_url' => route('games.show', $g->slug),
            'creator_url' => route('creators.show', $g->creator->id_creator),
        ];
    })->values();
@endphp

<div class="w-full min-h-[calc(100vh-4rem)] bg-[#0b1120]/90 backdrop-blur-md flex flex-col lg:flex-row"
     x-data="{
         games: @js($gamesJson),
         search: '',
         filter: '{{ $filter }}',
         selectedId: {{ $libraries->isNotEmpty() ? $libraries->first()->game->id_game : 'null' }},
         showHome: true,
         playModal: false,
         activeGameTitle: '',
         get filteredGames() {
             return this.games.filter(g => {
                 const matchSearch = g.title.toLowerCase().includes(this.search.toLowerCase()) || g.studio.toLowerCase().includes(this.search.toLowerCase());
                 const matchFilter = this.filter === 'semua' || (this.filter === 'gratis' && g.is_free) || (this.filter === 'berbayar' && !g.is_free);
                 return matchSearch && matchFilter;
             });
         },
         get selectedGame() {
             return this.games.find(g => g.id === this.selectedId) || null;
         },
         selectGame(id) {
             this.selectedId = id;
             this.showHome = false;
         }
     }">

    <!-- Left Steam-style Sidebar -->
    <aside class="w-full lg:w-72 xl:w-80 shrink-0 border-b lg:border-b-0 lg:border-r border-slate-800/90 bg-[#080d1a]/95 flex flex-col">
        <!-- Sidebar Top: HOME button -->
        <div class="p-3 border-b border-slate-800/80 flex items-center gap-2">
            <button type="button" @click="showHome = true"
                    :class="showHome ? 'bg-slate-800 text-white border-slate-700' : 'bg-[#0f172a] text-slate-300 border-slate-800 hover:text-white'"
                    class="flex-1 flex items-center gap-2.5 px-3 py-2 rounded-lg border text-xs font-bold tracking-wider uppercase transition">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Home Library
            </button>
        </div>

        <!-- Search & Filter -->
        <div class="p-3 space-y-2.5 border-b border-slate-800/80">
            <div class="relative">
                <input type="text" x-model="search" placeholder="Cari game di library..."
                       class="w-full rounded-lg bg-[#0f172a] border border-slate-800 pl-8 pr-3 py-1.5 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-blue-500">
                <svg class="w-3.5 h-3.5 text-slate-500 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="grid grid-cols-3 gap-1">
                <button type="button" @click="filter = 'semua'"
                        :class="filter === 'semua' ? 'bg-blue-600/20 border-blue-500/50 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-400 hover:text-white'"
                        class="py-1 rounded border text-[11px] font-medium transition">Semua</button>
                <button type="button" @click="filter = 'gratis'"
                        :class="filter === 'gratis' ? 'bg-blue-600/20 border-blue-500/50 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-400 hover:text-white'"
                        class="py-1 rounded border text-[11px] font-medium transition">Gratis</button>
                <button type="button" @click="filter = 'berbayar'"
                        :class="filter === 'berbayar' ? 'bg-blue-600/20 border-blue-500/50 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-400 hover:text-white'"
                        class="py-1 rounded border text-[11px] font-medium transition">Berbayar</button>
            </div>
        </div>

        <!-- Sidebar Game List -->
        <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">
            Semua Game (<span x-text="filteredGames.length"></span>)
        </div>

        <div class="flex-1 overflow-y-auto px-2 pb-4 space-y-1">
            <template x-if="filteredGames.length === 0">
                <p class="text-xs text-slate-500 px-3 py-4">Tidak ada game ditemukan.</p>
            </template>

            <template x-for="g in filteredGames" :key="g.id">
                <button type="button" @click="selectGame(g.id)"
                        :class="!showHome && selectedId === g.id ? 'bg-blue-600/25 text-white border-blue-500/40' : 'text-slate-300 hover:bg-slate-800/60 border-transparent'"
                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg border text-left transition group">
                    <span class="w-6 h-6 rounded-md overflow-hidden shrink-0">
                        <template x-if="g.cover_variant === 1"><x-game-icon :variant="1" class="w-full h-full" /></template>
                        <template x-if="g.cover_variant === 2"><x-game-icon :variant="2" class="w-full h-full" /></template>
                        <template x-if="g.cover_variant === 3"><x-game-icon :variant="3" class="w-full h-full" /></template>
                        <template x-if="g.cover_variant === 4"><x-game-icon :variant="4" class="w-full h-full" /></template>
                    </span>
                    <span class="text-xs font-medium truncate" x-text="g.title"></span>
                </button>
            </template>
        </div>
    </aside>

    <!-- Right Main Panel -->
    <div class="flex-1 flex flex-col min-w-0 bg-[#0d1424]/70">
        @if($libraries->isEmpty())
            <div class="flex-1 flex flex-col items-center justify-center p-12 text-center space-y-3">
                <p class="text-sm text-slate-400">Library kamu masih kosong.</p>
                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white">
                    Jelajahi Katalog Game
                </a>
            </div>
        @else
            <!-- HOME Overview Grid -->
            <div x-show="showHome" class="p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-extrabold text-white">Koleksi Game Saya</h1>
                        <p class="text-xs text-slate-400 mt-0.5">Klik salah satu game di daftar kiri atau kartu di bawah untuk melihat preview &amp; bermain.</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $libraries->count() }} Game Dimiliki</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <template x-for="g in filteredGames" :key="'card-' + g.id">
                        <button type="button" @click="selectGame(g.id)"
                                class="group text-left rounded-xl border border-slate-800 bg-[#0f172a] hover:border-blue-500/60 overflow-hidden transition flex flex-col">
                            <div class="aspect-[16/9] w-full bg-[#07192D] overflow-hidden">
                                <template x-if="g.cover_url"><img :src="g.cover_url" :alt="g.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-300"></template>
                                <template x-if="!g.cover_url && g.cover_variant === 1"><x-game-cover :variant="1" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" /></template>
                                <template x-if="!g.cover_url && g.cover_variant === 2"><x-game-cover :variant="2" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" /></template>
                                <template x-if="!g.cover_url && g.cover_variant === 3"><x-game-cover :variant="3" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" /></template>
                                <template x-if="!g.cover_url && g.cover_variant === 4"><x-game-cover :variant="4" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" /></template>
                            </div>
                            <div class="p-3.5 space-y-1">
                                <div class="font-bold text-sm text-white group-hover:text-blue-400 transition truncate" x-text="g.title"></div>
                                <div class="text-[11px] text-slate-400" x-text="g.studio + ' • ' + g.acquired_at"></div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Selected Game Steam-style Detail View -->
            <template x-if="!showHome && selectedGame">
                <div class="relative flex-1 flex flex-col overflow-hidden bg-[#060a14]">
                    <!-- Full-panel Ambient Theater Glow derived directly from the selected game's preview image -->
                    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
                        <div class="w-full h-full blur-[90px] saturate-150 scale-125 opacity-45">
                            <template x-if="selectedGame.cover_url"><img :src="selectedGame.cover_url" alt="" class="w-full h-full object-cover"></template>
                            <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 1"><x-game-cover :variant="1" :slice="true" class="w-full h-full" /></template>
                            <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 2"><x-game-cover :variant="2" :slice="true" class="w-full h-full" /></template>
                            <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 3"><x-game-cover :variant="3" :slice="true" class="w-full h-full" /></template>
                            <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 4"><x-game-cover :variant="4" :slice="true" class="w-full h-full" /></template>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-b from-[#060a14]/35 via-[#060a14]/55 to-[#060a14]/80"></div>
                    </div>

                    <!-- Top Hero Banner (taller, less cropped) with Game Icon + Title -->
                    <div class="relative z-10 h-80 sm:h-96 lg:h-[420px] w-full overflow-hidden border-b border-white/10">
                        <template x-if="selectedGame.cover_url"><img :src="selectedGame.cover_url" :alt="selectedGame.title" class="absolute inset-0 w-full h-full object-cover"></template>
                        <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 1"><x-game-cover :variant="1" :slice="true" class="absolute inset-0 w-full h-full" /></template>
                        <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 2"><x-game-cover :variant="2" :slice="true" class="absolute inset-0 w-full h-full" /></template>
                        <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 3"><x-game-cover :variant="3" :slice="true" class="absolute inset-0 w-full h-full" /></template>
                        <template x-if="!selectedGame.cover_url && selectedGame.cover_variant === 4"><x-game-cover :variant="4" :slice="true" class="absolute inset-0 w-full h-full" /></template>

                        <div class="absolute inset-0 bg-gradient-to-t from-[#080d1a] via-[#080d1a]/30 to-transparent"></div>
                        <div class="relative z-10 h-full p-6 sm:p-8 flex items-end">
                            <div class="flex items-center gap-4 sm:gap-5">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden border border-white/20 shadow-2xl shrink-0">
                                    <template x-if="selectedGame.cover_variant === 1"><x-game-icon :variant="1" class="w-full h-full" /></template>
                                    <template x-if="selectedGame.cover_variant === 2"><x-game-icon :variant="2" class="w-full h-full" /></template>
                                    <template x-if="selectedGame.cover_variant === 3"><x-game-icon :variant="3" class="w-full h-full" /></template>
                                    <template x-if="selectedGame.cover_variant === 4"><x-game-icon :variant="4" class="w-full h-full" /></template>
                                </div>
                                <div>
                                    <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight drop-shadow-md" x-text="selectedGame.title"></h1>
                                    <p class="text-xs sm:text-sm text-slate-300 mt-1" x-text="selectedGame.studio"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar (like Steam's INSTALL / PLAY + metadata strip) -->
                    <div class="relative z-10 px-6 sm:px-8 py-4 bg-[#0b1120]/70 backdrop-blur-md border-b border-white/10 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-6">
                            <template x-if="selectedGame.itch_url">
                                <a :href="selectedGame.itch_url" target="_blank" rel="noopener noreferrer"
                                   @click="fetch('/library/play/' + selectedGame.id, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })"
                                   class="px-6 py-2.5 rounded-lg bg-[#fa5c5c] hover:bg-[#ff6f6f] text-sm font-bold text-white tracking-wide uppercase shadow-lg shadow-[#fa5c5c]/25 transition flex items-center gap-2">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>Mainkan di Itch.io &nearr;</span>
                                </a>
                            </template>
                            <template x-if="!selectedGame.itch_url">
                                <button type="button"
                                        @click="activeGameTitle = selectedGame.title; playModal = true; fetch('/library/play/' + selectedGame.id, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })"
                                        class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-bold text-white tracking-wide uppercase shadow-lg shadow-blue-600/25 transition flex items-center gap-2">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    Unduh / Mainkan
                                </button>
                            </template>

                            <div class="flex flex-wrap items-center gap-6 text-xs">
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Diperoleh</div>
                                    <div class="text-slate-200 font-medium" x-text="selectedGame.acquired_at"></div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Studio</div>
                                    <a :href="selectedGame.creator_url" class="text-blue-400 hover:underline font-medium" x-text="selectedGame.studio"></a>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Kategori</div>
                                    <div class="text-slate-200 font-medium" x-text="selectedGame.category"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a :href="selectedGame.game_url"
                               class="px-3.5 py-2 rounded-lg border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition">
                                Halaman Game &amp; Ulasan
                            </a>

                            <form :action="'/library/' + selectedGame.id" method="POST"
                                  @submit="if (!confirm('Hapus ' + selectedGame.title + ' dari Library kamu?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-medium text-rose-300 transition">
                                    Hapus dari Library
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Lower Content -->
                    <div class="relative z-10 p-6 sm:p-8 grid grid-cols-1 xl:grid-cols-12 gap-6">
                        <div class="xl:col-span-8 space-y-5">
                            <div class="rounded-xl border border-white/10 bg-[#0f172a]/75 backdrop-blur-md p-5 space-y-3">
                                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tentang Game</h2>
                                <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line" x-text="selectedGame.description"></p>
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <template x-for="tag in selectedGame.tags" :key="tag">
                                        <span class="px-2.5 py-1 rounded-md bg-[#080d1a] border border-slate-800 text-xs text-slate-400" x-text="'#' + tag"></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-4 space-y-4">
                            <div class="rounded-xl border border-white/10 bg-[#0f172a]/75 backdrop-blur-md p-5 space-y-3">
                                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Koleksi</h2>
                                <div class="text-xs text-emerald-400 font-semibold flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    Lisensi Aktif di Library
                                </div>
                                <a :href="selectedGame.game_url"
                                   class="block w-full text-center py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition">
                                    Tulis Ulasan Pemain
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        @endif
    </div>

    <!-- Play / Download Build Modal -->
    <div x-show="playModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4" style="display: none;">
        <div @click.away="playModal = false" class="w-full max-w-md rounded-2xl border border-slate-700 bg-[#0f172a] p-6 space-y-4">
            <h3 class="text-lg font-bold text-white" x-text="activeGameTitle"></h3>
            <p class="text-sm text-slate-400">
                Build game siap dijalankan! File installer atau launcher Click'em! untuk game ini dapat diunduh secara aman.
            </p>
            <div class="rounded-xl border border-slate-800 bg-[#080d1a] p-3 text-xs text-emerald-400 font-mono">
                Status: Build Terverifikasi &bull; Siap Dimainkan
            </div>
            <div class="flex justify-end">
                <button @click="playModal = false" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
