@extends('layouts.app')
@section('title', "Riwayat Transaksi — Click'em!")

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight uppercase">Riwayat Transaksi &amp; Klaim Game</h1>
            <p class="text-xs text-slate-400 mt-1">Klik judul game untuk membuka halaman game. Status PENDING dikonfirmasi oleh pemilik studio.</p>
        </div>

        <div class="flex items-center gap-2">
            @foreach(['all' => "Semua ({$totalAll})", 'paid' => 'PAID', 'pending' => 'PENDING', 'failed' => 'FAILED'] as $key => $label)
                <a href="{{ route('player.transactions', ['status' => $key]) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider border transition {{ $status === $key ? 'bg-blue-600/20 border-blue-500 text-blue-300' : 'bg-[#0f172a] border-slate-800 text-slate-400 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="rounded-lg border border-slate-700/80 bg-[#0b1120] overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#0f172a] text-[11px] font-bold text-slate-300 uppercase tracking-wider border-b border-slate-700/80">
                    <tr>
                        <th class="px-5 py-3.5">ID Transaksi</th>
                        <th class="px-5 py-3.5">Judul Game</th>
                        <th class="px-5 py-3.5">Nominal</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="px-5 py-4 text-xs text-slate-400 font-mono font-semibold">#TRX-{{ $trx->id_transaction }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('games.show', $trx->game->slug) }}"
                               class="font-bold text-white hover:text-blue-400 hover:underline transition">
                                {{ $trx->game->title }}
                            </a>
                        </td>
                        <td class="px-5 py-4 font-bold">
                            @if((float)$trx->amount_paid <= 0)
                                <span class="text-blue-400">GRATIS</span>
                            @else
                                <span class="text-slate-100">Rp {{ number_format($trx->amount_paid, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($trx->payment_status === 'paid')
                                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-400">PAID</span>
                            @elseif($trx->payment_status === 'pending')
                                <a href="{{ route('payment.show', $trx->id_transaction) }}"
                                   class="text-xs font-extrabold uppercase tracking-wider text-amber-400 hover:underline">
                                    PENDING
                                </a>
                            @else
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#ff5a47]">FAILED</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-400">
                            {{ $trx->paid_at ? $trx->paid_at->format('d M Y, H:i') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $transactions->links() }}</div>
</div>
@endsection
