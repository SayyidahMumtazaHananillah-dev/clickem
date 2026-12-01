@extends('layouts.app')
@section('title', "Pembayaran #TRX-{$transaction->id_transaction} — Click'em!")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <span class="text-xs font-mono font-bold text-slate-400">#TRX-{{ $transaction->id_transaction }}</span>
            <h1 class="text-2xl font-extrabold text-white uppercase tracking-tight mt-0.5">Halaman Pembayaran</h1>
        </div>
        <div class="text-right">
            @if($transaction->payment_status === 'paid')
                <span class="text-sm font-extrabold uppercase tracking-wider text-emerald-400">PAID</span>
            @elseif($transaction->payment_status === 'pending')
                <span class="text-sm font-extrabold uppercase tracking-wider text-amber-400">PENDING</span>
            @else
                <span class="text-sm font-extrabold uppercase tracking-wider text-[#ff5a47]">FAILED</span>
            @endif
        </div>
    </div>

    <div class="rounded-lg border border-slate-700/80 bg-[#0b1120] p-6 space-y-6">
        <!-- Game & Tagihan -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-800">
            <div>
                <div class="text-xs text-slate-400">Item Pembelian</div>
                <a href="{{ route('games.show', $transaction->game->slug) }}" class="text-lg font-extrabold text-white hover:text-blue-400 transition">
                    {{ $transaction->game->title }}
                </a>
                <div class="text-xs text-slate-400 mt-0.5">Studio: {{ $transaction->game->creator->studio_name }}</div>
            </div>
            <div class="sm:text-right">
                <div class="text-xs text-slate-400">Total Pembayaran</div>
                <div class="text-2xl font-extrabold text-blue-400">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Instruksi Metode Pembayaran -->
        <div class="space-y-3">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Metode: {{ strtoupper($method === 'va' ? 'Virtual Account' : ($method === 'ewallet' ? 'E-Wallet (GoPay / OVO)' : 'QRIS Instan')) }}
            </div>

            <div class="rounded-lg border border-slate-800 bg-[#080d1a] p-4 space-y-2 text-sm">
                @if($method === 'va')
                    <div class="text-xs text-slate-400">Nomor Virtual Account</div>
                    <div class="text-lg font-mono font-bold text-white tracking-widest">8800 0{{ str_pad($transaction->id_transaction, 8, '0', STR_PAD_LEFT) }}</div>
                @elseif($method === 'ewallet')
                    <div class="text-xs text-slate-400">Kode Pembayaran E-Wallet</div>
                    <div class="text-lg font-mono font-bold text-white tracking-wider">CLK-{{ str_pad($transaction->id_transaction, 6, '0', STR_PAD_LEFT) }}</div>
                @else
                    <div class="text-xs text-slate-400">Kode Referensi QRIS</div>
                    <div class="text-lg font-mono font-bold text-white tracking-wider">QRIS-CLICKEM-{{ $transaction->id_transaction }}</div>
                @endif
                <p class="text-xs text-slate-400 pt-1">
                    Setelah melakukan transfer sesuai nominal di atas, status transaksi akan dikonfirmasi menjadi <strong class="text-emerald-400">PAID</strong> oleh pemilik studio (<strong class="text-white">{{ $transaction->game->creator->studio_name }}</strong>) dan game otomatis masuk ke My Library.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <a href="{{ route('player.transactions') }}"
               class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-xs font-bold uppercase tracking-wider text-white transition">
                Lihat Riwayat Transaksi
            </a>
            <a href="{{ route('games.show', $transaction->game->slug) }}"
               class="px-4 py-2.5 rounded-lg border border-slate-700 hover:bg-slate-800 text-xs font-semibold text-slate-300 transition">
                Kembali ke Halaman Game
            </a>
        </div>
    </div>
</div>
@endsection
