@extends('layouts.app')
@section('title', "Jelajahi Game — Click'em!")

@section('hero')
    @if($featuredGames->isNotEmpty() && !request()->filled('q') && !request()->filled('category') && !request()->filled('tag'))
    <section x-data="{
            active: 0,
            total: {{ $featuredGames->count() }},
            paused: false,
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total },
            init() {
                setInterval(() => { if (!this.paused && this.total > 1) this.next(); }, 6000);
            }
        }"
        @mouseenter="paused = true" @mouseleave="paused = false"
        class="relative w-full overflow-visible">

        <!-- YouTube-style Ambient Theater Glow -->
        @foreach($featuredGames as $idx => $fg)
        <div x-show="active === {{ $idx }}" x-transition.opacity.duration.700ms
             class="pointer-events-none absolute -inset-x-10 -bottom-16 top-4 -z-10 blur-3xl opacity-60 transition-all duration-700"
             style="background: radial-gradient(circle at 70% 45%, {{ $fg->cover_variant == 4 ? 'rgba(225,29,72,0.45)' : ($fg->cover_variant == 2 ? 'rgba(56,189,248,0.42)' : 'rgba(0,149,255,0.45)') }}, transparent 55%), radial-gradient(circle at 25% 65%, {{ $fg->cover_variant == 1 ? 'rgba(225,29,72,0.30)' : 'rgba(37,99,235,0.30)' }}, transparent 55%);">
        </div>
        @endforeach

        <div class="relative w-full h-[380px] sm:h-[430px] overflow-hidden border-b border-slate-800/80 shadow-[0_25px_70px_-15px_rgba(14,165,233,0.28)]">
            @foreach($featuredGames as $idx => $fg)
            <div x-show="active === {{ $idx }}"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-[1.01]"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute inset-0 w-full h-full">
                <!-- Full-bleed background artwork -->
                <x-game-cover :variant="$fg->cover_variant" :src="$fg->cover_url" :slice="true" class="absolute inset-0 w-full h-full" />

                <!-- Clickable full slide overlay link -->
                <a href="{{ route('games.show', $fg->slug) }}" aria-label="{{ $fg->title }}" class="absolute inset-0 z-10"></a>

                <!-- Theater gradient scrim for crisp left-side readability -->
                <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-r from-[#060a16]/95 via-[#060a16]/70 to-transparent"></div>
                <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-[#060a16]/80 via-transparent to-transparent"></div>

                <!-- Left-aligned overlay content -->
                <div class="pointer-events-none relative z-20 h-full max-w-7xl mx-auto px-12 sm:px-16 flex flex-col justify-center">
                    <div class="max-w-xl space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-rose-600/95 text-white text-[11px] font-bold uppercase tracking-wider shadow-lg shadow-rose-600/20">
                            &#9733; GAME UNGGULAN MINGGU INI
                            @if($fg->discount_percent > 0)
                                &bull; DISKON -{{ $fg->discount_percent }}%
                            @endif
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight drop-shadow-sm">
                            {{ $fg->title }}
                        </h1>

                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed line-clamp-3">
                            {{ $fg->description }}
                        </p>

                        <div class="pointer-events-auto flex flex-wrap items-center gap-3 pt-1">
                            <a href="{{ route('games.show', $fg->slug) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/30">
                                {{ $fg->is_free ? 'Lihat & Klaim — GRATIS' : 'Lihat Detail & Beli — Rp ' . number_format($fg->final_price, 0, ',', '.') }}
                            </a>
                            @if($fg->discount_percent > 0 && !$fg->is_free)
                                <span class="text-sm text-slate-400 line-through">
                                    Rp {{ number_format($fg->price, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Left / Right Slider Arrows -->
            <button @click="prev()" aria-label="Slide sebelumnya"
                    class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 border border-white/15 text-white flex items-center justify-center backdrop-blur-sm transition">
                &lt;
            </button>
            <button @click="next()" aria-label="Slide berikutnya"
                    class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 border border-white/15 text-white flex items-center justify-center backdrop-blur-sm transition">
                &gt;
            </button>

            <!-- Bottom Center Indicators -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
                @foreach($featuredGames as $dotIdx => $_)
                    <button @click="active = {{ $dotIdx }}"
                            :class="active === {{ $dotIdx }} ? 'w-7 bg-white' : 'w-2.5 bg-white/35 hover:bg-white/60'"
                            class="h-1.5 rounded-full transition-all"></button>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@section('content')
<div class="space-y-6">

    <!-- Filter & Sort Bar (Dark Dropdowns) -->
    @php
        $activeCat = $categories->firstWhere('slug', request('category'));
        $activeTag = $tags->firstWhere('slug', request('tag'));
        $filterLabel = $activeCat ? $activeCat->name : ($activeTag ? '#' . $activeTag->name : 'Pilih Kategori');
        $sortLabels = ['terbaru' => 'Terbaru', 'terpopuler' => 'Terpopuler', 'diskon' => 'Diskon'];
        $currentSortLabel = $sortLabels[$sort] ?? 'Terbaru';
    @endphp
    <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('home', request()->except(['category', 'tag', 'page'])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold border transition {{ !request('category') && !request('tag') ? 'bg-blue-600/20 border-blue-500/60 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-300 hover:text-white' }}">
                Semua
            </a>

            <!-- Dark Category & Tag Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button type="button" @click="open = !open" @click.away="open = false"
                        class="flex items-center gap-2.5 px-4 py-2 rounded-xl text-xs font-medium border transition {{ ($activeCat || $activeTag) ? 'bg-blue-600/20 border-blue-500/60 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-200 hover:border-slate-700' }}">
                    <span>{{ $filterLabel }}</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-transition
                     class="absolute left-0 mt-2 w-56 max-h-80 overflow-y-auto rounded-xl bg-[#0f172a] border border-slate-800 shadow-2xl py-1.5 z-40"
                     style="display: none;">
                    <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Kategori</div>
                    @foreach($categories as $cat)
                        <a href="{{ route('home', array_merge(request()->except(['tag', 'page']), ['category' => $cat->slug])) }}"
                           class="block px-3.5 py-2 text-xs transition {{ request('category') === $cat->slug ? 'bg-blue-600/20 text-blue-300 font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach

                    <div class="my-1.5 border-t border-slate-800"></div>
                    <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Tag Populer</div>
                    @foreach($tags as $tag)
                        <a href="{{ route('home', array_merge(request()->except(['category', 'page']), ['tag' => $tag->slug])) }}"
                           class="block px-3.5 py-2 text-xs transition {{ request('tag') === $tag->slug ? 'bg-blue-600/20 text-blue-300 font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Dark Sort Dropdown -->
        <div class="relative self-start sm:self-auto" x-data="{ open: false }">
            <button type="button" @click="open = !open" @click.away="open = false"
                    class="flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0f172a] border border-slate-800 hover:border-slate-700 text-xs text-slate-300 transition">
                <span class="text-slate-400">Urutkan berdasarkan:</span>
                <span class="font-semibold text-white">{{ $currentSortLabel }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div x-show="open" x-transition
                 class="absolute right-0 mt-2 w-48 rounded-xl bg-[#0f172a] border border-slate-800 shadow-2xl py-1.5 z-40"
                 style="display: none;">
                @foreach($sortLabels as $key => $label)
                    <a href="{{ route('home', array_merge(request()->except('page'), ['sort' => $key])) }}"
                       class="block px-3.5 py-2 text-xs transition {{ $sort === $key ? 'bg-blue-600/20 text-blue-300 font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Game Catalog Grid -->
    @if($games->isEmpty())
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-12 text-center">
            <p class="text-slate-400 text-sm">Belum ada game yang sesuai dengan filter pencarian Anda.</p>
            <a href="{{ route('home') }}" class="inline-block mt-3 text-sm text-blue-400 hover:underline">Reset Filter</a>
        </div>
    @else
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-7 pt-2">
            @foreach($games as $game)
            <a href="{{ route('games.show', $game->slug) }}"
               class="group relative flex flex-col">
                @if($game->discount_percent > 0 && !$game->is_free)
                    <x-discount-seal :percent="$game->discount_percent" size="sm" />
                @endif

                <div class="relative aspect-[16/10] rounded-lg bg-[#07192D] overflow-hidden border border-slate-800/80 group-hover:border-blue-500/50 transition">
                    <x-game-cover :variant="$game->cover_variant" :src="$game->cover_url" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" />
                    @if($game->itch_url)
                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#fa5c5c]/90 text-white text-[10px] font-bold uppercase tracking-wider shadow">
                            Itch.io
                        </span>
                    @endif
                </div>
                <div class="pt-3 flex-1 flex flex-col justify-between gap-1.5">
                    <div>
                        <h3 class="font-bold text-sm text-white group-hover:text-blue-400 transition line-clamp-1">
                            {{ $game->title }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ $game->creator->studio_name }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 pt-0.5">
                        @if($game->is_free)
                            <span class="text-xs font-bold text-emerald-400 tracking-wide">GRATIS</span>
                        @else
                            <span class="text-sm font-bold text-white">Rp {{ number_format($game->final_price, 0, ',', '.') }}</span>
                            @if($game->discount_percent > 0)
                                <span class="text-xs text-slate-500 line-through">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                            @endif
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </section>

        <div class="pt-4">
            {{ $games->links() }}
        </div>
    @endif
</div>
@endsection
