@extends('layouts.app')
@section('title', "{$user->display_name_or_username} — My Profile")

@section('hero')
<!-- Full-width Profile Banner -->
<div class="relative w-full h-52 sm:h-64 overflow-hidden border-b border-slate-800/80">
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('{{ $user->banner_url ?: asset('images/aura-bg.jpg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#060a16] via-[#060a16]/45 to-transparent"></div>
</div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto -mt-20 relative z-10 space-y-10 pb-8">
    <!-- Profile Header (No heavy box, natural flow) -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div class="flex flex-col sm:flex-row sm:items-end gap-5">
            <!-- Avatar -->
            <div class="relative w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 border-[#060a16] bg-blue-600 shadow-2xl shrink-0 flex items-center justify-center">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->display_name_or_username }}" class="w-full h-full object-cover">
                @else
                    <span class="text-3xl font-extrabold text-white uppercase">{{ substr($user->username, 0, 2) }}</span>
                @endif
            </div>

            <div class="space-y-1.5 pb-1">
                <div class="flex flex-wrap items-baseline gap-3">
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">{{ $user->display_name_or_username }}</h1>
                    <span class="text-sm text-slate-400">{{ '@' . $user->username }}</span>
                </div>

                <!-- Presence Status (Online / Offline / Playing - no box) -->
                <div class="flex items-center gap-2 text-sm">
                    @if($user->presence_status === 'playing' && $user->playingGame)
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-400 animate-pulse"></span>
                        <span class="text-blue-300 font-medium">
                            Playing <a href="{{ route('games.show', $user->playingGame->slug) }}" class="underline decoration-blue-400/50 hover:text-white">{{ $user->playingGame->title }}</a>
                        </span>
                    @elseif($user->presence_status === 'offline')
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                        <span class="text-slate-400">Offline</span>
                    @else
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        <span class="text-emerald-300 font-medium">Online</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 pb-1">
            <a href="{{ route('player.profile.edit') }}"
               class="px-4 py-2 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-white transition">
                Edit Profile
            </a>
            @if($user->isPlayer())
                <a href="{{ route('player.studio.form') }}"
                   class="px-4 py-2 rounded-xl border border-blue-500/40 bg-blue-600/15 hover:bg-blue-600/25 text-xs font-semibold text-blue-300 transition">
                    {{ $user->creator ? 'Status Pengajuan Studio' : 'Ajukan Jadi Creator' }}
                </a>
            @endif
        </div>
    </div>

    <!-- Bio & Social Links -->
    @if($user->bio || !empty($user->social_links))
    <div class="space-y-3 max-w-2xl">
        @if($user->bio)
            <p class="text-sm text-slate-300 leading-relaxed">{{ $user->bio }}</p>
        @endif

        @if(!empty($user->social_links))
            <div class="flex flex-wrap items-center gap-4 pt-1">
                @foreach($user->social_links as $link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-400 hover:text-blue-300 hover:underline">
                        <span>&#8599;</span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    @endif

    <!-- Clean Inline Stats Strip (not boxed) -->
    <div class="flex flex-wrap items-center gap-8 sm:gap-12 py-5 border-y border-slate-800/80">
        <div>
            <div class="text-2xl font-extrabold text-white">{{ $totalGames }}</div>
            <div class="text-xs text-slate-400">Game di Library</div>
        </div>
        <div>
            <div class="text-2xl font-extrabold text-blue-400">{{ number_format($totalMinutes / 60, 1, ',', '.') }} jam</div>
            <div class="text-xs text-slate-400">Total Waktu Main</div>
        </div>
        <div>
            <div class="text-2xl font-extrabold text-white">{{ $reviewCount }}</div>
            <div class="text-xs text-slate-400">Ulasan Ditulis</div>
        </div>
    </div>

    <!-- Top 3 Game Paling Sering Dimainkan -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-white">Game Paling Sering Dimainkan</h2>
            <a href="{{ route('player.library') }}" class="text-xs text-blue-400 hover:underline">Lihat semua di Library &rarr;</a>
        </div>

        @if($topGames->isEmpty())
            <p class="text-sm text-slate-400 py-4">Belum ada game di library kamu.</p>
        @else
            <div class="divide-y divide-slate-800/70">
                @foreach($topGames as $idx => $lib)
                <a href="{{ route('games.show', $lib->game->slug) }}"
                   class="py-4 flex items-center justify-between gap-4 group hover:bg-white/[0.02] px-2 -mx-2 rounded-xl transition">
                    <div class="flex items-center gap-4 min-w-0">
                        <span class="text-sm font-bold text-slate-500 w-5 text-center">#{{ $idx + 1 }}</span>
                        <div class="w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-white/10">
                            <x-game-icon :variant="$lib->game->cover_variant" class="w-full h-full" />
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-white group-hover:text-blue-400 transition truncate">{{ $lib->game->title }}</div>
                            <div class="text-xs text-slate-400">{{ $lib->game->creator->studio_name }} &bull; {{ $lib->game->category->name }}</div>
                        </div>
                    </div>

                    <div class="text-right shrink-0">
                        <div class="text-sm font-bold text-slate-200">{{ $lib->formatted_playtime }}</div>
                        <div class="text-[11px] text-slate-500">waktu bermain</div>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
