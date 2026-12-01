@extends('layouts.app')
@section('title', "Game Khusus Itch.io — Click'em! Studio")

@section('content')
@php
    $selectedCategory = old('id_category', $categories->first()?->id_category);
    $selectedTags = old('tags', []);
    $selectedVisibility = old('visibility', 'published');
@endphp

<div class="space-y-6"
     x-data="{
         title: @js(old('title', '')),
         slug: @js(old('slug', '')),
         itchUrl: @js(old('itch_url', '')),
         categoryId: {{ (int) $selectedCategory }},
         selectedTags: @js(array_map('intval', $selectedTags)),
         visibility: @js($selectedVisibility),
         updateSlug() {
             this.slug = this.title.toLowerCase().trim()
                 .replace(/[^a-z0-9\s-]/g, '')
                 .replace(/\s+/g, '-')
                 .replace(/-+/g, '-');
         },
         toggleTag(id) {
             if (this.selectedTags.includes(id)) {
                 this.selectedTags = this.selectedTags.filter(t => t !== id);
             } else if (this.selectedTags.length < 5) {
                 this.selectedTags.push(id);
             }
         }
     }">

    <!-- Studio Subnav -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('creator.dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Dashboard</a>
            <a href="{{ route('creator.games.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Upload Game</a>
            <a href="{{ route('creator.games.special') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#fa5c5c]/60 bg-[#fa5c5c]/15 text-[#ff8585]">Game Khusus (Itch.io)</a>
            <a href="{{ route('creator.profile') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Profil Studio</a>
            <a href="{{ route('creator.reports') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Ulasan &amp; Laporan</a>
            <a href="{{ route('creator.transactions') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Transaksi</a>
        </div>

        <a href="{{ route('creator.dashboard') }}"
           class="px-4 py-2 rounded-xl border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <!-- Special Itch.io Header Banner -->
    <div class="rounded-2xl border border-[#fa5c5c]/30 bg-gradient-to-r from-[#fa5c5c]/15 via-[#0f172a] to-[#0f172a] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-[#fa5c5c]/20 border border-[#fa5c5c]/40 text-[#ff8585] text-[11px] font-bold uppercase tracking-wider">
                &#9733; Halaman Khusus &bull; Itch.io Integration
            </div>
            <h1 class="text-2xl font-extrabold text-white">Tambah Game Khusus (Terhubung ke Itch.io)</h1>
            <p class="text-sm text-slate-300 max-w-2xl">
                Daftarkan game buatanmu yang sudah di-upload ke <span class="text-[#ff8585] font-semibold">itch.io</span> agar pemain bisa langsung memainkan gamenya dari halaman detail maupun My Library.
            </p>
        </div>
    </div>

    <form action="{{ route('creator.games.special.store') }}"
          method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        <input type="hidden" name="id_category" :value="categoryId">
        <input type="hidden" name="visibility" :value="visibility">
        <template x-for="tagId in selectedTags" :key="tagId">
            <input type="hidden" name="tags[]" :value="tagId">
        </template>

        <!-- Left Form -->
        <div class="lg:col-span-8 space-y-5">
            <!-- Itch.io Link Card (Highlighted) -->
            <div class="rounded-2xl border border-[#fa5c5c]/40 bg-[#0f172a] p-6 space-y-3 shadow-lg shadow-[#fa5c5c]/5">
                <div class="flex items-center justify-between gap-2">
                    <label for="itch_url" class="block text-sm font-bold text-white">
                        Link Game Itch.io <span class="text-[#ff8585]">*</span>
                    </label>
                    <span class="text-[11px] font-semibold text-[#ff8585] bg-[#fa5c5c]/10 border border-[#fa5c5c]/30 px-2.5 py-0.5 rounded-full">
                        Wajib Diisi
                    </span>
                </div>
                <input type="url" id="itch_url" name="itch_url" x-model="itchUrl" required
                       placeholder="https://username.itch.io/nama-game"
                       class="w-full rounded-xl bg-[#080d1a] border border-[#fa5c5c]/40 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#fa5c5c]">
                @error('itch_url')
                    <p class="text-xs text-rose-400">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-400">
                    Masukkan URL lengkap halaman game di itch.io (contoh: <code class="text-slate-300">https://studio-kamu.itch.io/judul-game</code>). Tombol "Mainkan di Itch.io" akan muncul otomatis untuk game ini.
                </p>
            </div>

            <!-- Standard Game Metadata -->
            <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Judul Game <span class="text-rose-400">*</span></label>
                        <input type="text" name="title" x-model="title" @input="updateSlug()" required
                               placeholder="Nama game spesial kamu"
                               class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">
                        @error('title')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Slug URL</label>
                        <input type="text" name="slug" x-model="slug"
                               placeholder="slug-url-otomatis"
                               class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-slate-300 placeholder-slate-500 focus:outline-none focus:border-blue-500">
                        @error('slug')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Game <span class="text-rose-400">*</span></label>
                    <textarea name="description" rows="4" required
                              placeholder="Ceritakan gameplay, kontrol, fitur utama, dan cara bermain game kamu..."
                              class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('description', '') }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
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
                        <label class="block text-xs text-slate-400 mb-1.5">Harga (Rp) &mdash; isi 0 jika Gratis</label>
                        <input type="number" name="price" min="0" step="1000" value="{{ old('price', 0) }}" required
                               class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Diskon (%)</label>
                        <input type="number" name="discount_percent" min="0" max="100" value="{{ old('discount_percent', 0) }}" required
                               class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="space-y-2.5">
                    <label class="block text-xs text-slate-400">Visibilitas Rilis</label>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach(['published' => 'PUBLISHED', 'draft' => 'DRAFT', 'unlisted' => 'UNLISTED'] as $vis => $label)
                            <button type="button" @click="visibility = '{{ $vis }}'"
                                    :class="visibility === '{{ $vis }}' ? 'border-emerald-500 bg-emerald-500/20 text-emerald-300' : 'border-slate-700 bg-[#080d1a] text-slate-400 hover:text-white'"
                                    class="px-4 py-2 rounded-xl border text-xs font-bold uppercase transition">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="lg:col-span-4 space-y-5" x-data="{ previewUrl: '' }">
            <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5 space-y-3">
                <h3 class="text-sm font-bold text-white">Cover Art Game</h3>
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#07192D]">
                    <template x-if="previewUrl">
                        <img :src="previewUrl" alt="Preview Cover" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!previewUrl">
                        <x-game-cover :variant="1" :slice="true" class="w-full h-full" />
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
                        class="col-span-2 py-2.5 rounded-xl bg-[#fa5c5c] hover:bg-[#ff6f6f] text-sm font-bold text-white transition shadow-lg shadow-[#fa5c5c]/20">
                    Simpan Game Itch.io
                </button>
                <a href="{{ route('creator.dashboard') }}"
                   class="py-2.5 rounded-xl border border-slate-700 hover:bg-slate-800 text-sm font-medium text-slate-300 text-center transition">
                    Batal
                </a>
            </div>

            <!-- Existing Itch.io Games by this Creator -->
            <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5 space-y-3">
                <h3 class="text-sm font-bold text-white">Game Itch.io Terdaftar ({{ $specialGames->count() }})</h3>
                @if($specialGames->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada game yang terhubung ke Itch.io.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach($specialGames as $sg)
                        <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-3 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <a href="{{ route('games.show', $sg->slug) }}" class="text-xs font-bold text-white hover:text-blue-400 transition">
                                    {{ $sg->title }}
                                </a>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $sg->visibility === 'published' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-300' }}">
                                    {{ $sg->visibility }}
                                </span>
                            </div>
                            <a href="{{ $sg->itch_url }}" target="_blank" rel="noopener noreferrer"
                               class="block text-[11px] text-[#ff8585] hover:underline truncate">
                                {{ $sg->itch_url }} &nearr;
                            </a>
                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('games.show', $sg->slug) }}" class="text-[11px] text-blue-400 hover:underline">Lihat Halaman</a>
                                <span class="text-slate-600">&bull;</span>
                                <a href="{{ route('creator.games.edit', $sg->id_game) }}" class="text-[11px] text-slate-300 hover:underline">Edit</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>
@endsection
