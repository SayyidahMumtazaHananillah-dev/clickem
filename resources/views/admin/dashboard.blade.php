@extends('layouts.app')
@section('title', "Admin Control Center — Click'em!")

@section('content')
<div class="space-y-6" x-data="{ tab: '{{ $tab }}' }">
    <!-- Admin Subnav Tabs (Admin 01-05) -->
    <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-2 flex flex-wrap items-center gap-1.5">
        <button @click="tab = 'overview'"
                :class="tab === 'overview' ? 'border-blue-500/60 bg-blue-600/20 text-white' : 'border-transparent text-slate-400 hover:text-white'"
                class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
            Ringkasan Sistem
        </button>
        <button @click="tab = 'reports'"
                :class="tab === 'reports' ? 'border-blue-500/60 bg-blue-600/20 text-white' : 'border-transparent text-slate-400 hover:text-white'"
                class="px-4 py-2 rounded-xl border text-xs font-semibold transition flex items-center gap-2">
            Antrean Laporan
            @if($pendingReportsCount > 0)
                <span class="px-1.5 py-0.5 rounded bg-rose-500/20 border border-rose-500/40 text-rose-300 text-[10px]">{{ $pendingReportsCount }}</span>
            @endif
        </button>
        <button @click="tab = 'users'"
                :class="tab === 'users' ? 'border-blue-500/60 bg-blue-600/20 text-white' : 'border-transparent text-slate-400 hover:text-white'"
                class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
            Kelola User
        </button>
        <button @click="tab = 'taxonomy'"
                :class="tab === 'taxonomy' ? 'border-blue-500/60 bg-blue-600/20 text-white' : 'border-transparent text-slate-400 hover:text-white'"
                class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
            Kategori &amp; Tag
        </button>
        <button @click="tab = 'moderation'"
                :class="tab === 'moderation' ? 'border-blue-500/60 bg-blue-600/20 text-white' : 'border-transparent text-slate-400 hover:text-white'"
                class="px-4 py-2 rounded-xl border text-xs font-semibold transition">
            Moderasi &amp; Transaksi
        </button>
    </div>

    <!-- 4 Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5">
            <div class="text-2xl font-extrabold text-blue-400">{{ number_format($totalUsers, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Total User &amp; Creator</div>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5">
            <div class="text-2xl font-extrabold text-white">{{ number_format($publishedGamesCount, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Game Terbit</div>
        </div>
        <div class="rounded-2xl border border-rose-500/40 bg-[#0f172a] p-5">
            <div class="text-2xl font-extrabold text-rose-400">{{ $pendingReportsCount }}</div>
            <div class="text-xs text-slate-400 mt-1">Antrean Laporan Terbuka</div>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-5">
            <div class="text-2xl font-extrabold text-emerald-400">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Total Transaksi (PAID)</div>
        </div>
    </div>

    <!-- Admin 01: Ringkasan Aktivitas Sistem Terbaru -->
    <div x-show="tab === 'overview'" class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
        <h2 class="text-base font-bold text-white">Ringkasan Aktivitas Sistem Terbaru</h2>
        <div class="space-y-2.5">
            @foreach($reports->take(2) as $rep)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-3 flex items-center justify-between gap-3 text-xs">
                    <span class="text-slate-300">Laporan baru dari <strong class="text-white">{{ '@' . $rep->user->username }}</strong> untuk {{ $rep->target_type }} #{{ $rep->target_id }}</span>
                    <span class="text-rose-400 shrink-0">{{ $rep->created_at->diffForHumans() }}</span>
                </div>
            @endforeach
            @foreach($transactions->take(2) as $trx)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-3 flex items-center justify-between gap-3 text-xs">
                    <span class="text-slate-300">Transaksi #TRX-{{ $trx->id_transaction }} ({{ $trx->game->title }}) berstatus <strong class="uppercase text-white">{{ $trx->payment_status }}</strong></span>
                    <span class="text-emerald-400 shrink-0">{{ $trx->paid_at ? $trx->paid_at->diffForHumans() : 'Pending' }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Admin 03: Kelola User & Creator + Pengajuan Studio -->
    <div x-show="tab === 'overview' || tab === 'users'" class="space-y-6">
        @if($studioRequests->isNotEmpty())
        <div class="rounded-2xl border border-amber-500/40 bg-[#0f172a] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Pengajuan Creator Studio ({{ $studioRequests->count() }})</h2>
                <span class="text-xs text-amber-300">Menunggu persetujuan Admin</span>
            </div>

            <div class="space-y-3">
                @foreach($studioRequests as $req)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="text-sm font-bold text-white">
                            {{ $req->studio_name }}
                            <span class="text-xs font-normal text-slate-400">({{ '@' . $req->user->username }} &bull; {{ $req->user->email }})</span>
                        </div>
                        @if($req->bio)
                            <p class="text-xs text-slate-400">{{ $req->bio }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <form action="{{ route('admin.studio.approve', $req->user->id_user) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-semibold text-white">
                                Setujui (ACC)
                            </button>
                        </form>
                        <form action="{{ route('admin.studio.reject', $req->user->id_user) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-semibold text-rose-300">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="text-base font-bold text-white">Kelola User &amp; Creator</h2>
            <span class="text-xs text-slate-400">Status: ACTIVE / SUSPENDED / BANNED</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#111a2e] text-[11px] text-slate-400 uppercase border-y border-slate-800">
                    <tr>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3.5 font-medium text-white">
                            {{ $u->creator ? $u->creator->studio_name . ' ' : '' }}<span class="text-slate-400">({{ '@' . $u->username }})</span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-400 text-xs">{{ $u->email }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border border-blue-500/40 bg-blue-500/10 text-blue-300">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border
                                {{ $u->status === 'active' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : ($u->status === 'suspended' ? 'border-amber-500/40 bg-amber-500/10 text-amber-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300') }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if(!$u->isAdmin())
                            <div class="inline-flex items-center gap-2">
                                <form action="{{ route('admin.users.status', $u->id_user) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                            class="rounded-lg bg-[#080d1a] border border-slate-700 px-2.5 py-1 text-xs text-slate-200 focus:outline-none">
                                        <option value="active" @selected($u->status === 'active')>Active</option>
                                        <option value="suspended" @selected($u->status === 'suspended')>Suspended</option>
                                        <option value="banned" @selected($u->status === 'banned')>Banned</option>
                                    </select>
                                </form>
                                @if($u->status !== 'banned')
                                <form action="{{ route('admin.users.status', $u->id_user) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="banned">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-semibold text-rose-300">
                                        Ban
                                    </button>
                                </form>
                                @endif
                            </div>
                            @else
                                <span class="text-xs text-slate-500">Super Admin</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>
    </div>

    <!-- Admin 02: Antrean Laporan & Moderasi -->
    <div x-show="tab === 'reports' || tab === 'overview'" class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
        <h2 class="text-base font-bold text-white">Antrean Laporan &amp; Moderasi (reports)</h2>
        @if($reports->isEmpty())
            <p class="text-sm text-slate-500">Belum ada laporan masuk.</p>
        @else
            <div class="space-y-3">
                @foreach($reports as $rep)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded border border-rose-500/40 bg-rose-500/10 text-rose-300 font-bold uppercase">
                                LAPORAN {{ $rep->target_type }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border
                                {{ $rep->status === 'pending' ? 'border-amber-500/40 bg-amber-500/10 text-amber-300' : ($rep->status === 'resolved' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-400') }}">
                                {{ $rep->status }}
                            </span>
                        </div>
                        <span class="text-blue-400">Pelapor: {{ '@' . $rep->user->username }} &bull; {{ $rep->reason }}</span>
                    </div>

                    @if($rep->target_review)
                        <p class="text-sm text-slate-200">Komentar oleh {{ '@' . $rep->target_review->user->username }}: "{{ $rep->target_review->comment }}"</p>
                    @elseif($rep->target_game)
                        <p class="text-sm text-slate-200">Game: {{ $rep->target_game->title }}</p>
                    @endif

                    @if($rep->status === 'pending')
                    <div class="flex flex-wrap items-center gap-2">
                        <form action="{{ route('admin.reports.resolve', $rep->id_report) }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="resolve">
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-rose-500/50 bg-rose-500/15 hover:bg-rose-500/25 text-xs font-semibold text-rose-200">
                                {{ $rep->target_type === 'review' ? 'Hapus/Sembunyikan Komentar (is_deleted = true)' : 'Take Down Game (HIDDEN)' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.reports.resolve', $rep->id_report) }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-300">
                                Tolak Laporan (REJECTED)
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Admin 04: Kelola Master Kategori & Tag (2-Column) -->
    <div x-show="tab === 'overview' || tab === 'taxonomy'" class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <!-- Master Kategori -->
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Master Kategori (categories)</h2>
            <form action="{{ route('admin.taxonomy.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="hidden" name="type" value="category">
                <input type="text" name="name" required placeholder="Tambah kategori baru..."
                       class="flex-1 rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-blue-500">
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white shrink-0">
                    + Tambah
                </button>
            </form>

            <div class="space-y-2">
                @foreach($categories as $cat)
                <div x-data="{ editing: false, val: @js($cat->name) }"
                     class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-2.5 flex items-center justify-between gap-2">
                    <div x-show="!editing" class="text-sm text-slate-200">{{ $cat->name }} <span class="text-xs text-slate-500">({{ $cat->games_count }})</span></div>
                    <form x-show="editing" action="{{ route('admin.taxonomy.update', ['type' => 'category', 'id' => $cat->id_category]) }}" method="POST" class="flex-1 flex gap-2" style="display: none;">
                        @csrf @method('PUT')
                        <input type="text" name="name" x-model="val" class="flex-1 rounded-lg bg-[#080d1a] border border-slate-700 px-2.5 py-1 text-xs text-white">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-xs text-white">Simpan</button>
                    </form>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" @click="editing = !editing" class="px-2.5 py-1 rounded-lg border border-slate-700 text-xs text-slate-300 hover:bg-slate-800">Edit</button>
                        <form action="{{ route('admin.categories.delete', $cat->id_category) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-500/40 bg-rose-500/10 text-xs text-rose-300 hover:bg-rose-500/20">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Master Tag -->
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Master Tag (tags)</h2>
            <form action="{{ route('admin.taxonomy.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="hidden" name="type" value="tag">
                <input type="text" name="name" required placeholder="Tambah #tag baru..."
                       class="flex-1 rounded-xl bg-[#080d1a] border border-slate-700 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-blue-500">
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white shrink-0">
                    + Tambah
                </button>
            </form>

            <div class="space-y-2">
                @foreach($tags as $tag)
                <div x-data="{ editing: false, val: @js($tag->name) }"
                     class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-2.5 flex items-center justify-between gap-2">
                    <div x-show="!editing" class="text-sm text-blue-400">#{{ $tag->name }}</div>
                    <form x-show="editing" action="{{ route('admin.taxonomy.update', ['type' => 'tag', 'id' => $tag->id_tag]) }}" method="POST" class="flex-1 flex gap-2" style="display: none;">
                        @csrf @method('PUT')
                        <input type="text" name="name" x-model="val" class="flex-1 rounded-lg bg-[#080d1a] border border-slate-700 px-2.5 py-1 text-xs text-white">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-xs text-white">Simpan</button>
                    </form>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" @click="editing = !editing" class="px-2.5 py-1 rounded-lg border border-slate-700 text-xs text-slate-300 hover:bg-slate-800">Edit</button>
                        <form action="{{ route('admin.tags.delete', $tag->id_tag) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-500/40 bg-rose-500/10 text-xs text-rose-300 hover:bg-rose-500/20">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Admin 05: Moderasi Game & Log Transaksi Platform -->
    <div x-show="tab === 'overview' || tab === 'moderation'" class="space-y-6">
        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Kontrol Moderasi Game (/admin/games)</h2>
            <div class="space-y-3">
                @foreach($games as $g)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-sm text-white font-medium">
                        {{ $g->title }} <span class="text-slate-400 font-normal">&bull; {{ $g->creator->studio_name }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border
                            {{ $g->moderation === 'approved' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300' }}">
                            {{ $g->moderation }}
                        </span>
                        <form action="{{ route('admin.games.moderation', $g->id_game) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg border border-slate-700 hover:bg-slate-800 text-xs font-medium text-slate-200 transition">
                                {{ $g->moderation === 'approved' ? 'Set HIDDEN' : 'Set APPROVED' }}
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-[#0f172a] p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Log Transaksi Platform (/admin/transactions)</h2>
            <div class="space-y-2.5">
                @foreach($transactions as $trx)
                <div class="rounded-xl border border-slate-800 bg-[#0b1120] px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div class="text-slate-300">
                        <span class="font-mono text-xs text-slate-400">#TRX-{{ $trx->id_transaction }}</span>
                        &bull; <span class="text-white">{{ '@' . $trx->user->username }}</span>
                        &bull; {{ $trx->game->title }}
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-blue-400">
                            {{ (float)$trx->amount_paid <= 0 ? 'GRATIS' : 'Rp ' . number_format($trx->amount_paid, 0, ',', '.') }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border
                            {{ $trx->payment_status === 'paid' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-300' : ($trx->payment_status === 'pending' ? 'border-slate-600 bg-slate-800 text-slate-300' : 'border-rose-500/40 bg-rose-500/10 text-rose-300') }}">
                            {{ $trx->payment_status }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
