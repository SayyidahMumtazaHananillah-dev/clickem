<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Click'em! — Indie Game Marketplace")</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #060a16;
            background-image:
                linear-gradient(180deg, rgba(6, 10, 22, 0.78) 0%, rgba(6, 10, 22, 0.88) 100%),
                url("{{ asset('images/aura-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #f1f5f9;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        textarea:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #080d1a inset !important;
            -webkit-text-fill-color: #f1f5f9 !important;
            caret-color: #f1f5f9;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-blue-600 selection:text-white"
      x-data="{
          reportModalOpen: false,
          reportTargetType: 'review',
          reportTargetId: null,
          reportPreview: '',
          reportCategory: 'Spam / Promosi Ilegal',
          openReport(type, id, preview) {
              this.reportTargetType = type;
              this.reportTargetId = id;
              this.reportPreview = preview;
              this.reportModalOpen = true;
          }
      }">

    @if(!View::hasSection('hide_chrome'))
    <!-- Navbar -->
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-[#0b1120]/90 backdrop-blur-md">
        <div class="w-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-600/20">
                        <svg class="w-4 h-4 text-white fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                    <span class="font-bold text-lg tracking-tight text-white">
                        @if(request()->is('creator*'))
                            Click'em! Studio
                        @else
                            Click'em!
                        @endif
                    </span>
                </a>

                @if(request()->is('admin*'))
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border border-rose-500/40 bg-rose-500/10 text-rose-300">
                            ADMIN CONTROL CENTER
                        </span>
                        <a href="{{ route('home') }}"
                           class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/80 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                            Lihat Halaman User &rarr;
                        </a>
                    </div>
                @else
                    <nav class="hidden md:flex items-center gap-2 text-sm">
                        <a href="{{ route('home') }}"
                           class="py-1.5 transition-all duration-300 {{ request()->routeIs('home', 'games.show', 'creators.show') ? 'px-4 font-extrabold text-white tracking-wider scale-105' : 'px-2.5 font-medium text-slate-400 hover:text-white' }}">
                            Home
                        </a>
                        @auth
                            <a href="{{ route('player.library') }}"
                               class="py-1.5 transition-all duration-300 {{ request()->routeIs('player.library') ? 'px-4 font-extrabold text-white tracking-wider scale-105' : 'px-2.5 font-medium text-slate-400 hover:text-white' }}">
                                My Library
                            </a>
                            <a href="{{ route('player.profile') }}"
                               class="py-1.5 transition-all duration-300 {{ request()->routeIs('player.profile', 'player.profile.edit', 'player.transactions', 'player.studio.form') ? 'px-4 font-extrabold text-white tracking-wider scale-105' : 'px-2.5 font-medium text-slate-400 hover:text-white' }}">
                                My Profile
                            </a>
                            @if(auth()->user()->isCreator() || auth()->user()->isAdmin())
                                <a href="{{ route('creator.dashboard') }}"
                                   class="py-1.5 transition-all duration-300 {{ request()->is('creator*') ? 'px-4 font-extrabold text-white tracking-wider scale-105' : 'px-2.5 font-medium text-slate-400 hover:text-white' }}">
                                    Creator Studio
                                </a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="ml-2 px-3 py-1 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-semibold text-rose-300 transition">
                                    &larr; Kembali ke Admin
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>

            <div class="flex items-center gap-3">
                @if(!request()->is('admin*') && !request()->is('creator*'))
                <form action="{{ route('home') }}" method="GET" class="hidden sm:block">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari game, studio, #tag..."
                               class="w-52 lg:w-64 bg-[#0f172a] border border-slate-800 rounded-lg pl-3.5 pr-9 py-1.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-blue-500">
                        <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>
                </form>
                @endif

                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-2.5 bg-[#0f172a] border border-slate-800 hover:border-slate-700 rounded-lg px-3 py-1.5 text-sm transition">
                            <span class="w-6 h-6 rounded-full bg-blue-600/20 border border-blue-500/40 text-blue-400 text-xs font-bold flex items-center justify-center uppercase">
                                {{ substr(auth()->user()->username, 0, 2) }}
                            </span>
                            <span class="hidden sm:inline text-slate-200 font-medium">{{ '@' . auth()->user()->username }}</span>
                        </button>

                        <div x-show="open" x-transition
                             class="absolute right-0 mt-2 w-52 rounded-xl bg-[#0f172a] border border-slate-800 shadow-2xl py-1.5 z-50"
                             style="display: none;">
                            <a href="{{ route('player.library') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800/70 hover:text-white">My Library</a>
                            <a href="{{ route('player.transactions') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800/70 hover:text-white">Riwayat Transaksi</a>
                            <a href="{{ route('player.profile') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800/70 hover:text-white">My Profile</a>
                            @if(auth()->user()->isPlayer())
                                <a href="{{ route('player.studio.form') }}" class="block px-4 py-2 text-sm text-blue-400 hover:bg-slate-800/70">Ajukan Jadi Creator</a>
                            @endif
                            @if(auth()->user()->isCreator() || auth()->user()->isAdmin())
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('creator.dashboard') }}" class="block px-4 py-2 text-sm text-blue-400 hover:bg-slate-800/70">Creator Studio</a>
                                <a href="{{ route('creator.profile') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800/70">Profil Studio</a>
                                <a href="{{ route('creator.reports') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800/70">Ulasan & Laporan</a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-rose-400 hover:bg-slate-800/70">Admin Control Center</a>
                            @endif
                            <div class="my-1 border-t border-slate-800"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-400 hover:bg-slate-800/70">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg border border-slate-700 text-sm font-medium text-slate-200 hover:bg-slate-800 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-medium text-white transition">Daftar</a>
                @endauth
            </div>
        </div>
    </header>
    @endif

    <!-- Flash Messages -->
    @yield('hero')

    @if(session('success') || session('error') || session('info') || $errors->any())
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 mt-4 space-y-2">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                {{ session('error') }}
            </div>
        @endif
        @if(session('info'))
            <div class="rounded-xl border border-blue-500/40 bg-blue-500/10 px-4 py-3 text-sm text-blue-300">
                {{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @endif

    <!-- Main Content -->
    @if(View::hasSection('full_bleed'))
        <main class="flex-1 w-full">
            @yield('content')
        </main>
    @else
        <main class="flex-1 max-w-[1400px] w-full mx-auto px-4 sm:px-8 py-6">
            @yield('content')
        </main>
    @endif

    @if(!View::hasSection('hide_chrome') && !View::hasSection('full_bleed'))
    <!-- Footer -->
    <footer class="border-t border-slate-800/70 py-6 mt-12">
        <div class="w-full px-4 sm:px-6 flex items-center justify-center text-center text-xs text-slate-500">
            <span>&copy; {{ date('Y') }} Click'em! Indie Game Marketplace.</span>
        </div>
    </footer>
    @endif

    <!-- Global Report Modal (Figma 04. Components) -->
    @auth
    <div x-show="reportModalOpen" x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
         style="display: none;">
        <div @click.away="reportModalOpen = false"
             class="w-full max-w-lg rounded-2xl bg-[#0f172a] border border-rose-400/50 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="text-rose-400">&#9888;</span>
                    Laporkan Konten ke Admin
                </h3>
                <button @click="reportModalOpen = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <div class="rounded-xl border border-rose-400/40 bg-rose-500/5 p-3 mb-4 text-xs text-rose-200">
                <p class="font-semibold text-rose-300 mb-1">Konten yang Dilaporkan:</p>
                <p x-text="reportPreview" class="line-clamp-3 text-slate-300"></p>
            </div>

            <form action="{{ route('reports.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="target_type" :value="reportTargetType">
                <input type="hidden" name="target_id" :value="reportTargetId">
                <input type="hidden" name="category_reason" :value="reportCategory">

                <div>
                    <label class="block text-xs text-slate-400 mb-2">Alasan Pelaporan</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Spam / Promosi Ilegal', 'Ujaran Kebencian', 'Pelecehan', 'Lainnya'] as $catReason)
                            <button type="button" @click="reportCategory = '{{ $catReason }}'"
                                    :class="reportCategory === '{{ $catReason }}' ? 'border-rose-400 bg-rose-500/20 text-rose-200' : 'border-slate-700 bg-slate-900 text-slate-400'"
                                    class="px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                                {{ $catReason }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <textarea name="reason" rows="3" required
                              placeholder="Jelaskan pelanggaran pedoman komunitas Click'em!..."
                              class="w-full rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-rose-400"></textarea>
                </div>

                <div class="flex justify-end gap-2.5">
                    <button type="button" @click="reportModalOpen = false"
                            class="px-4 py-2 rounded-lg border border-slate-700 text-sm font-medium text-slate-300 hover:bg-slate-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-rose-500/20 border border-rose-400/60 hover:bg-rose-500/30 text-sm font-semibold text-rose-200 transition">
                        Kirim Laporan ke Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endauth
</body>
</html>
