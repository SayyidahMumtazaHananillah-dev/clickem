@extends('layouts.app')
@section('title', "{$game->title} — Click'em!")

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-8 space-y-8">
        <div class="relative">
            <!-- YouTube-style Ambient Theater Glow derived directly from the cover image -->
            <div class="pointer-events-none absolute -inset-6 sm:-inset-10 -z-10 overflow-hidden rounded-3xl blur-3xl opacity-70 saturate-150">
                <x-game-cover :variant="$game->cover_variant" :src="$game->cover_url" :slice="true" class="w-full h-full scale-110" />
            </div>

            <div class="relative rounded-lg border border-white/10 bg-[#07192D] overflow-hidden shadow-[0_20px_60px_-15px_rgba(0,0,0,0.8)]">
                <div class="aspect-[16/9]">
                    <x-game-cover :variant="$game->cover_variant" :src="$game->cover_url" :slice="true" class="w-full h-full" />
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $game->title }}</h1>
                    @if($game->itch_url)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fa5c5c]/15 border border-[#fa5c5c]/40 text-[#ff8585] text-xs font-bold uppercase tracking-wider">
                            &#9733; Game Khusus &bull; Itch.io
                        </span>
                    @endif
                </div>
                <span class="text-xs text-slate-500">{{ number_format($game->view_count) }} views</span>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
                <span class="text-slate-300 font-medium">{{ $game->category->name }}</span>
                @foreach($game->tags as $tag)
                    <span>&bull;</span>
                    <a href="{{ route('home', ['tag' => $tag->slug]) }}" class="hover:text-white transition">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>

            <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">{{ $game->description }}</p>

            @auth
                <div class="pt-1 flex justify-end">
                    <button type="button"
                            @click="openReport('game', {{ $game->id_game }}, '{{ addslashes($game->title) }} oleh {{ addslashes($game->creator->studio_name) }}')"
                            class="text-xs font-medium text-rose-400 hover:text-rose-300 hover:underline transition">
                        Laporkan Game
                    </button>
                </div>
            @endauth
        </div>

        <!-- Reviews Section (is_deleted = false) -->
        <div class="pt-6 border-t border-slate-800/80 space-y-5" x-data="{ showReviewForm: false, rating: 5 }">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Ulasan Pemain ({{ $game->visibleReviews->count() }})</h2>
                @auth
                    @if($ownsGame)
                        <button type="button" @click="showReviewForm = !showReviewForm"
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white transition">
                            &#9733; Tulis Ulasan
                        </button>
                    @endif
                @endauth
            </div>

            <!-- Form Ulasan (Figma 04. Components) -->
            @auth
                @if($ownsGame)
                <form x-show="showReviewForm" x-transition action="{{ route('reviews.store', $game->slug) }}" method="POST"
                      class="rounded-xl border border-slate-700 bg-[#080d1a] p-4 space-y-3" style="display: none;">
                    @csrf
                    <input type="hidden" name="rating" :value="rating">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Pilih Rating (1&ndash;5 Bintang)</label>
                        <div class="flex items-center gap-1.5">
                            <template x-for="star in [1,2,3,4,5]" :key="star">
                                <button type="button" @click="rating = star"
                                        :class="star <= rating ? 'text-sky-400' : 'text-slate-700'"
                                        class="text-2xl leading-none transition">&#9733;</button>
                            </template>
                            <span class="ml-2 text-xs text-slate-300" x-text="rating + ' / 5'"></span>
                        </div>
                    </div>
                    <div>
                        <textarea name="comment" rows="3" required
                                  placeholder="Tulis pengalaman bermainmu..."
                                  class="w-full rounded-xl bg-[#0f172a] border border-slate-700 px-3.5 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-blue-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showReviewForm = false" class="px-3 py-1.5 rounded-lg border border-slate-700 text-xs text-slate-400">Batal</button>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white">Kirim Ulasan</button>
                    </div>
                </form>
                @endif
            @endauth

            @if($game->visibleReviews->isEmpty())
                <p class="text-sm text-slate-500">Belum ada ulasan untuk game ini.</p>
            @else
                <div class="space-y-3">
                    @foreach($game->visibleReviews as $review)
                    <div x-data="{ menuOpen: false, vote: null, helpful: 0, unhelpful: 0 }"
                         class="rounded-lg border border-slate-800 bg-[#0b1120] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-semibold text-white">{{ '@' . $review->user->username }}</span>
                                    <span class="text-slate-500">&bull;</span>
                                    <span class="text-sky-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                        @endfor
                                        {{ $review->rating }}/5
                                    </span>
                                    <span class="text-slate-500">&bull; {{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-slate-300">{{ $review->comment }}</p>
                            </div>

                            @auth
                            <div class="relative shrink-0">
                                <button type="button" @click="menuOpen = !menuOpen" @click.away="menuOpen = false"
                                        aria-label="Opsi ulasan"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5.5a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5.5a1.5 1.5 0 110-3 1.5 1.5 0 010 3z"/>
                                    </svg>
                                </button>

                                <div x-show="menuOpen" x-transition
                                     class="absolute right-0 mt-1 w-44 rounded-lg bg-[#0f172a] border border-slate-800 shadow-xl py-1 z-30"
                                     style="display: none;">
                                    <button type="button"
                                            @click="menuOpen = false; openReport('review', {{ $review->id_review }}, '@{{ $review->user->username }} ({{ $review->rating }}/5): {{ addslashes($review->comment) }}')"
                                            class="w-full text-left px-3.5 py-2 text-xs text-rose-300 hover:bg-slate-800/70 transition">
                                        Laporkan komentar
                                    </button>
                                </div>
                            </div>
                            @endauth
                        </div>

                        <!-- Helpful / Unhelpful Options -->
                        <div class="flex items-center gap-4 pt-1 border-t border-slate-800/60 text-xs">
                            <button type="button"
                                    @click="if (vote === 'up') { vote = null; helpful--; } else { if (vote === 'down') unhelpful--; vote = 'up'; helpful++; }"
                                    :class="vote === 'up' ? 'text-blue-400 font-semibold' : 'text-slate-400 hover:text-slate-200'"
                                    class="inline-flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                                <span>Membantu</span>
                                <span x-show="helpful > 0" x-text="'(' + helpful + ')'"></span>
                            </button>

                            <button type="button"
                                    @click="if (vote === 'down') { vote = null; unhelpful--; } else { if (vote === 'up') helpful--; vote = 'down'; unhelpful++; }"
                                    :class="vote === 'down' ? 'text-rose-400 font-semibold' : 'text-slate-400 hover:text-slate-200'"
                                    class="inline-flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/></svg>
                                <span>Tidak membantu</span>
                                <span x-show="unhelpful > 0" x-text="'(' + unhelpful + ')'"></span>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column (Purchase & Creator Card) -->
    <div class="lg:col-span-4 space-y-5">
        <div class="relative rounded-lg border border-slate-800 bg-[#0f172a]/90 p-6 space-y-4">
            @if($game->discount_percent > 0 && !$game->is_free)
                <x-discount-seal :percent="$game->discount_percent" />
            @endif

            <div>
                @if($game->discount_percent > 0 && !$game->is_free)
                    <div class="relative inline-block mb-2 overflow-hidden rounded-full px-2.5 py-0.5">
                        <span class="pointer-events-none absolute inset-0 blur-sm" style="background: linear-gradient(90deg, rgba(186,18,0,0.45), rgba(186,18,0,0.18), transparent);"></span>
                        <span class="relative text-xs font-extrabold uppercase tracking-wider text-[#ff5a47]">
                            Diskon {{ $game->discount_percent }}%
                        </span>
                    </div>
                @endif

                @if($game->is_free)
                    <div class="text-2xl font-extrabold text-emerald-400">GRATIS</div>
                @else
                    <div class="text-3xl font-extrabold text-white">Rp {{ number_format($game->final_price, 0, ',', '.') }}</div>
                    @if($game->discount_percent > 0)
                        <div class="text-xs text-slate-500 mt-1">Harga normal <span class="line-through">Rp {{ number_format($game->price, 0, ',', '.') }}</span></div>
                    @endif
                @endif
            </div>

            @auth
                @if($ownsGame)
                    <a href="{{ route('player.library') }}"
                       class="block w-full text-center py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-sm font-semibold text-white transition">
                        Buka My Library
                    </a>
                @elseif($game->is_free)
                    <form action="{{ route('checkout.process', $game->slug) }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="voucher">
                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                            Klaim Game Gratis
                        </button>
                    </form>
                @else
                    <a href="{{ route('checkout.show', $game->slug) }}"
                       class="block w-full text-center py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                        Beli Game
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="block w-full text-center py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition">
                    {{ $game->is_free ? 'Masuk untuk Klaim' : 'Masuk untuk Beli' }}
                </a>
            @endauth

            @if($game->itch_url)
                <a href="{{ $game->itch_url }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full py-3 rounded-lg bg-[#fa5c5c] hover:bg-[#ff6f6f] text-sm font-bold text-white transition shadow-lg shadow-[#fa5c5c]/20">
                    <span>Mainkan di Itch.io</span>
                    <span>&nearr;</span>
                </a>
            @endif
        </div>

        <div class="rounded-lg border border-slate-800 bg-[#0f172a] p-6 space-y-3">
            <p class="text-xs font-medium text-slate-400">Studio Kreator</p>
            <a href="{{ route('creators.show', $game->creator->id_creator) }}" class="group flex items-center gap-3.5">
                <span class="w-11 h-11 rounded-full overflow-hidden bg-blue-600 flex items-center justify-center text-white font-bold text-sm uppercase shrink-0">
                    @if($game->creator->avatar_url)
                        <img src="{{ $game->creator->avatar_url }}" alt="{{ $game->creator->studio_name }}" class="w-full h-full object-cover">
                    @else
                        {{ substr($game->creator->studio_name, 0, 2) }}
                    @endif
                </span>
                <div>
                    <h3 class="text-base font-bold text-white group-hover:text-blue-400 transition">
                        {{ $game->creator->studio_name }}
                    </h3>
                    <span class="text-xs text-slate-400">{{ '@' . $game->creator->user->username }}</span>
                </div>
            </a>
            @if($game->creator->bio)
                <p class="text-xs text-slate-400 leading-relaxed">{{ $game->creator->bio }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
