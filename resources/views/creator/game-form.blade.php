@extends('layouts.app')
@section('title', ($game ? "Edit Game: {$game->title}" : "Upload Game Baru") . " — Click'em! Studio")

@section('content')
@php
    $selectedCategory = old('id_category', $game?->id_category ?? $categories->first()?->id_category);
    $selectedTags = old('tags', $game ? $game->tags->pluck('id_tag')->toArray() : []);
    $selectedVisibility = old('visibility', $game?->visibility ?? 'draft');
@endphp

<div class="space-y-6"
     x-data="{
         title: @js(old('title', $game?->title ?? '')),
         slug: @js(old('slug', $game?->slug ?? '')),
         categoryId: {{ (int) $selectedCategory }},
         selectedTags: @js(array_map('intval', $selectedTags)),
         visibility: @js($selectedVisibility),
         updateSlug() {
             if ({{ $game ? 'false' : 'true' }}) {
                 this.slug = this.title.toLowerCase().trim()
                     .replace(/[^a-z0-9\s-]/g, '')
                     .replace(/\s+/g, '-')
                     .replace(/-+/g, '-');
             }
         },
         toggleTag(id) {
             if (this.selectedTags.includes(id)) {
                 this.selectedTags = this.selectedTags.filter(t => t !== id);
             } else if (this.selectedTags.length < 5) {
                 this.selectedTags.push(id);
             }
         }
     }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Creator Studio &mdash; {{ $game ? 'Edit Game' : 'Upload Game' }}</h1>
            <p class="text-sm text-slate-400 mt-0.5">Lengkapi metadata game, harga, diskon, serta visibilitas rilis di katalog Click'em!.</p>
        </div>
        <a href="{{ route('creator.dashboard') }}"
           class="px-4 py-2 rounded-xl border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition self-start">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <form action="{{ $game ? route('creator.games.update', $game->id_game) : route('creator.games.store') }}"
          method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @if($game) @method('PUT') @endif

        <input type="hidden" name="id_category" :value="categoryId">
        <input type="hidden" name="visibility" :value="visibility">
        <template x-for="tagId in selectedTags" :key="tagId">
            <input type="hidden" name="tags[]" :value="tagId">
        </template>

        <!-- Left Form -->
        <div class="lg:col-span-8 rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Judul Game</label>
                    <input type="text" name="title" x-model="title" @input="updateSlug()" required
                           placeholder="Nama game"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Slug URL</label>
                    <input type="text" name="slug" x-model="slug"
                           placeholder="Slug URL"
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-slate-300 placeholder-slate-500 focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Game</label>
                <textarea name="description" rows="4" required
                          placeholder="Ceritakan gameplay, fitur utama, dan keunikan game indie kamu..."
                          class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('description', $game?->description ?? '') }}</textarea>
            </div>

            <div class="space-y-2.5">
                <label class="block text-xs text-slate-400">Kategori</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                        <button type="button" @click="categoryId = {{ $cat->id_category }}"
                                :class="categoryId === {{ $cat->id_category }} ? 'border-blue-500 bg-blue-600/20 text-blue-300' : 'border-slate-700 bg-[#080d1a] text-slate-400 hover:text-white'"
                                class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="space-y-2.5">
                <label class="block text-xs text-slate-400">Tags Game (Pilih hingga 5)</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <button type="button" @click="toggleTag({{ $tag->id_tag }})"
                                :class="selectedTags.includes({{ $tag->id_tag }}) ? 'border-blue-500 bg-blue-600/20 text-blue-300' : 'border-slate-700 bg-[#080d1a] text-slate-400 hover:text-white'"
                                class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                            #{{ $tag->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Harga (Rp)</label>
                    <input type="number" name="price" min="0" step="1000" value="{{ old('price', (int)($game?->price ?? 0)) }}"
                           @if($game) disabled @else required @endif
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm {{ $game ? 'text-slate-500 cursor-not-allowed' : 'text-white' }} focus:outline-none focus:border-blue-500">
                    @if($game)
                        <p class="text-[11px] text-slate-500 mt-1">Harga awal tidak dapat diubah setelah game dirilis (atur promo lewat Diskon).</p>
                    @endif
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Diskon (%)</label>
                    <input type="number" name="discount_percent" min="0" max="100" value="{{ old('discount_percent', $game?->discount_percent ?? 0) }}" required
                           class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Link Itch.io (Opsional — untuk Game Khusus)</label>
                <input type="url" name="itch_url" value="{{ old('itch_url', $game?->itch_url ?? '') }}"
                       placeholder="https://username.itch.io/nama-game"
                       class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#fa5c5c]">
            </div>

            <div class="space-y-2.5">
                <label class="block text-xs text-slate-400">Visibilitas Rilis</label>
                <div class="flex flex-wrap gap-2.5">
                    @foreach(['draft' => 'DRAFT', 'published' => 'PUBLISHED', 'unlisted' => 'UNLISTED'] as $vis => $label)
                        <button type="button" @click="visibility = '{{ $vis }}'"
                                :class="visibility === '{{ $vis }}' ? 'border-emerald-500 bg-emerald-500/20 text-emerald-300' : 'border-slate-700 bg-[#080d1a] text-slate-400 hover:text-white'"
                                class="px-4 py-2 rounded-xl border text-xs font-bold uppercase transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="lg:col-span-4 space-y-5" x-data="{ previewUrl: @js($game?->cover_url ?? '') }">
            <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5 space-y-3">
                <h3 class="text-sm font-bold text-white">Cover Art Game</h3>
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#07192D]">
                    <template x-if="previewUrl">
                        <img :src="previewUrl" alt="Preview Cover" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!previewUrl">
                        <x-game-cover :variant="$game ? $game->cover_variant : 1" :slice="true" class="w-full h-full" />
                    </template>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Upload Gambar Cover (Opsional)</label>
                    <input type="file" name="cover_image" accept="image/*"
                           @change="if ($event.target.files[0]) previewUrl = URL.createObjectURL($event.target.files[0])"
                           class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer">
                    <p class="text-[11px] text-slate-500 mt-1">JPG/PNG/WebP maksimal 4MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <button type="submit"
                        class="col-span-2 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                    Simpan Game
                </button>
                <a href="{{ route('creator.dashboard') }}"
                   class="py-2.5 rounded-xl border border-slate-700 hover:bg-slate-800 text-sm font-medium text-slate-300 text-center transition">
                    Batal
                </a>
            </div>

            @if($game)
            <!-- Creator 03: Daftar Ulasan pada Game Ini -->
            <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5 space-y-3">
                <h3 class="text-sm font-bold text-white">Daftar Ulasan pada Game Ini</h3>
                <p class="text-[11px] text-rose-300">Creator tidak dapat menghapus ulasan &mdash; hanya dapat melaporkan ke Admin.</p>

                @if($game->visibleReviews->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada ulasan pada game ini.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach($game->visibleReviews as $rev)
                        <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-3 flex items-start justify-between gap-3">
                            <div class="space-y-1">
                                <div class="text-xs">
                                    <span class="font-semibold text-white">{{ '@' . $rev->user->username }}</span>
                                    <span class="text-sky-400 ml-1">{{ $rev->rating }}/5</span>
                                </div>
                                <p class="text-xs text-slate-300">{{ $rev->comment }}</p>
                            </div>
                            <button type="button"
                                    @click="openReport('review', {{ $rev->id_review }}, '@{{ $rev->user->username }} ({{ $rev->rating }}/5): {{ addslashes($rev->comment) }}')"
                                    class="shrink-0 px-2.5 py-1 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-[11px] font-medium text-rose-300 transition">
                                Laporkan
                            </button>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
            @endif
        </div>
    </form>
</div>
@endsection
