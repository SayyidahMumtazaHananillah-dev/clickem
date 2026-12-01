@extends('layouts.app')
@section('title', "Transaksi Studio — Click'em! Studio")

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('creator.dashboard') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Dashboard</a>
        <a href="{{ route('creator.games.create') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Upload Game</a>
        <a href="{{ route('creator.games.special') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-[#fa5c5c]/40 bg-[#fa5c5c]/10 text-[#ff8585] hover:bg-[#fa5c5c]/20 transition">Game Khusus (Itch.io)</a>
        <a href="{{ route('creator.profile') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Profil Studio</a>
        <a href="{{ route('creator.reports') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-800 bg-[#0f172a] text-slate-400 hover:text-white">Ulasan &amp; Laporan</a>
        <a href="{{ route('creator.transactions') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border border-blue-500/50 bg-blue-600/20 text-blue-300">Transaksi</a>
    </div>

    <div>
        <h1 class="text-2xl font-extrabold text-white">Transaksi &amp; Konfirmasi Pembayaran &mdash; {{ $creator->studio_name }}</h1>
        <p class="text-xs text-slate-400 mt-1">Hanya pemilik studio yang dapat mengonfirmasi transaksi berstatus PENDING menjadi PAID.</p>
    </div>

    <div class="rounded-lg border border-slate-700/80 bg-[#0b1120] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0f172a] text-[11px] font-bold text-slate-300 uppercase tracking-wider border-b border-slate-700/80">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-5 py-3.5">Pembeli</th>
                        <th class="px-5 py-3.5">Game</th>
                        <th class="px-5 py-3.5">Nominal</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Konfirmasi Studio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs text-slate-400">#TRX-{{ $trx->id_transaction }}</td>
                        <td class="px-5 py-4 text-white font-medium">{{ '@' . $trx->user->username }}</td>
                        <td class="px-5 py-4 text-slate-200 font-semibold">{{ $trx->game->title }}</td>
                        <td class="px-5 py-4 font-bold text-slate-100">
                            {{ (float)$trx->amount_paid <= 0 ? 'GRATIS' : 'Rp ' . number_format($trx->amount_paid, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4">
                            @if($trx->payment_status === 'paid')
                                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-400">PAID</span>
                            @elseif($trx->payment_status === 'pending')
                                <span class="text-xs font-extrabold uppercase tracking-wider text-amber-400">PENDING</span>
                            @else
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#ff5a47]">FAILED</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if($trx->payment_status === 'pending')
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('creator.transactions.status', $trx->id_transaction) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="paid">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-xs font-bold text-white">
                                            Konfirmasi PAID
                                        </button>
                                    </form>
                                    <form action="{{ route('creator.transactions.status', $trx->id_transaction) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="failed">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-bold text-rose-300">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-slate-500">{{ $trx->paid_at ? $trx->paid_at->format('d M Y') : 'Selesai' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada transaksi untuk game studio Anda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
