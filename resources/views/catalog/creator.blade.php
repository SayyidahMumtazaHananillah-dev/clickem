@extends('layouts.app')
@section('title', "{$creator->studio_name} — Click'em!")

@section('hero')
<!-- Full-width Studio Banner -->
<div class="relative w-full h-52 sm:h-64 overflow-hidden border-b border-slate-800/80">
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('{{ $creator->user?->banner_url ?: asset('images/aura-bg.jpg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#060a16] via-[#060a16]/50 to-transparent"></div>
</div>
@endsection

@section('content')
@php
    $sortLabels = [
        'terbaru' => 'Tanggal Dibuat (Terbaru)',
        'terlama' => 'Tanggal Dibuat (Terlama)',
        'rating' => 'Rating Tertinggi',
        'terpopuler' => 'Terpopuler',
        'diskon' => 'Diskon Terbesar',
        'harga_terendah' => 'Harga Terendah',
        'harga_tertinggi' => 'Harga Tertinggi',
    ];
    $currentSortLabel = $sortLabels[$sort] ?? 'Tanggal Dibuat (Terbaru)';
@endphp

<div class="-mt-16 relative z-10 space-y-8 pb-8">
    <!-- Studio Header (Natural, non-boxy like profile) -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-6 border-b border-slate-800/80">
        <div class="flex flex-col sm:flex-row sm:items-end gap-5">
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden border-4 border-[#060a16] bg-blue-600 flex items-center justify-center text-white font-extrabold text-2xl shrink-0 uppercase shadow-2xl">
                @if($creator->avatar_url)
                    <img src="{{ $creator->avatar_url }}" alt="{{ $creator->studio_name }}" class="w-full h-full object-cover">
                @else
                    {{ substr($creator->studio_name, 0, 2) }}
                @endif
            </div>

            <div class="space-y-1.5">
                <div class="flex flex-wrap items-baseline gap-2.5">
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">{{ $creator->studio_name }}</h1>
                    <span class="text-sm text-slate-400">{{ '@' . $creator->user->username }}</span>
                </div>

                @if($creator->bio)
                    <p class="text-sm text-slate-300 max-w-2xl">{{ $creator->bio }}</p>
                @endif

                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400 pt-0.5">
                    <span>{{ $games->count() }} Game Dipublikasikan</span>
                    @if($creator->social_link)
                        <span>&bull;</span>
                        <a href="{{ $creator->social_link }}" target="_blank" rel="noopener" class="text-blue-400 hover:underline">{{ $creator->social_link }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Games Section + Dark Sort Dropdown -->
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-white">Game oleh {{ $creator->studio_name }}</h2>

            <div class="relative self-start sm:self-auto" x-data="{ open: false }">
                <button type="button" @click="open = !open" @click.away="open = false"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0f172a] border border-slate-800 hover:border-slate-700 text-xs text-slate-300 transition">
                    <span class="text-slate-400">Urutkan berdasarkan:</span>
                    <span class="font-semibold text-white">{{ $currentSortLabel }}</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-transition
                     class="absolute right-0 mt-2 w-56 rounded-lg bg-[#0f172a] border border-slate-800 shadow-2xl py-1.5 z-40"
                     style="display: none;">
                    @foreach($sortLabels as $key => $label)
                        <a href="{{ route('creators.show', ['id' => $creator->id_creator, 'sort' => $key]) }}"
                           class="block px-3.5 py-2 text-xs transition {{ $sort === $key ? 'bg-blue-600/20 text-blue-300 font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if($games->isEmpty())
            <div class="rounded-lg border border-slate-800 bg-[#0f172a] p-10 text-center text-sm text-slate-400">
                Studio ini belum mempublikasikan game.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-7 pt-2">
                @foreach($games as $game)
                <a href="{{ route('games.show', $game->slug) }}"
                   class="group relative flex flex-col">
                    @if($game->discount_percent > 0 && !$game->is_free)
                        <x-discount-seal :percent="$game->discount_percent" size="sm" />
                    @endif

                    <div class="aspect-[16/10] rounded-lg bg-[#07192D] overflow-hidden border border-slate-800/80 group-hover:border-blue-500/50 transition">
                        <x-game-cover :variant="$game->cover_variant" :src="$game->cover_url" :slice="true" class="w-full h-full group-hover:scale-105 transition duration-300" />
                    </div>
                    <div class="pt-3 flex-1 flex flex-col justify-between gap-1.5">
                        <div>
                            <h3 class="font-bold text-sm text-white group-hover:text-blue-400 transition line-clamp-1">{{ $game->title }}</h3>
                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-2">
                                <span>{{ $game->category->name }}</span>
                                @if($game->avg_rating)
                                    <span>&bull; &#9733; {{ number_format($game->avg_rating, 1) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-0.5">
                            @if($game->is_free)
                                <span class="text-xs font-bold text-emerald-400">GRATIS</span>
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
            </div>
        @endif
    </div>
</div>
@endsection
