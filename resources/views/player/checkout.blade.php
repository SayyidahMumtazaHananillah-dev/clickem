@extends('layouts.app')
@section('title', "Checkout: {$game->title} — Click'em!")

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ method: 'qris' }">
    <div class="text-xs text-slate-400">
        <a href="{{ route('home') }}" class="hover:text-white">Home</a> /
        <a href="{{ route('games.show', $game->slug) }}" class="hover:text-white">{{ $game->title }}</a> /
        <span class="text-slate-200">Checkout</span>
    </div>

    <h1 class="text-2xl font-extrabold text-white">Checkout Pembelian</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <form action="{{ route('checkout.process', $game->slug) }}" method="POST"
              class="lg:col-span-7 space-y-6">
            @csrf
            <input type="hidden" name="payment_method" :value="method">

            <div class="flex flex-col sm:flex-row gap-4 pb-6 border-b border-slate-800/80">
                <div class="w-full sm:w-44 aspect-[16/10] rounded-lg overflow-hidden bg-[#07192D] shrink-0">
                    <x-game-cover :variant="$game->cover_variant" :src="$game->cover_url" :slice="true" class="w-full h-full object-cover" />
                </div>
                <div class="space-y-1.5">
                    <h2 class="text-xl font-bold text-white">{{ $game->title }}</h2>
                    <p class="text-xs text-slate-400">oleh {{ $game->creator->studio_name }} &bull; {{ $game->category->name }}</p>
                    <div class="flex items-center gap-3 pt-1">
                        @if($game->discount_percent > 0)
                            <span class="text-sm text-slate-500 line-through">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                        @endif
                        <span class="text-xl font-extrabold text-white">
                            Rp {{ number_format($game->final_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-xs text-slate-400">Pilih Metode Pembayaran</label>
                <div class="flex flex-wrap gap-2.5">
                    @foreach(['qris' => 'QRIS Instan', 'ewallet' => 'E-Wallet (GoPay / OVO)', 'va' => 'Virtual Account'] as $key => $label)
                        <button type="button" @click="method = '{{ $key }}'"
                                :class="method === '{{ $key }}' ? 'border-blue-500 bg-blue-600/20 text-blue-300' : 'border-slate-700 bg-[#080d1a] text-slate-400 hover:text-white'"
                                class="px-4 py-2 rounded-lg border text-xs font-semibold transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/20">
                Bayar Sekarang
            </button>
        </form>

        <!-- Ringkasan Tagihan -->
        <div class="lg:col-span-5 rounded-lg border border-slate-800 bg-[#0f172a]/90 p-6 space-y-4">
            <h3 class="text-base font-bold text-white">Ringkasan Tagihan</h3>
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between text-slate-400">
                    <span>Harga Asli</span>
                    <span class="text-slate-200">Rp {{ number_format($game->price, 0, ',', '.') }}</span>
                </div>
                @if($game->discount_percent > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Diskon Creator (-{{ $game->discount_percent }}%)</span>
                    <span class="text-[#ff5a47]">- Rp {{ number_format($game->price - $game->final_price, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-slate-400">
                    <span>Biaya Platform</span>
                    <span class="text-emerald-400">Rp 0 (Gratis)</span>
                </div>
                <div class="pt-3 border-t border-slate-800 flex justify-between items-center">
                    <span class="font-bold text-white">Total Bayar</span>
                    <span class="text-xl font-extrabold text-blue-400">Rp {{ number_format($game->final_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
