@props(['percent', 'size' => 'md'])

@php
    $dim = $size === 'sm' ? 'w-14 h-14 -top-3 -right-3' : 'w-20 h-20 -top-5 -right-4';
@endphp

<div {{ $attributes->merge(['class' => "absolute {$dim} z-20 select-none pointer-events-none rotate-12 drop-shadow-[0_6px_14px_rgba(186,18,0,0.4)]"]) }}
     aria-label="Diskon {{ $percent }}%">
    <svg viewBox="0 0 100 100" class="w-full h-full">
        <polygon fill="#BA1200" points="50,2 58,12 70,5 73,17 86,15 84,27 97,30 90,41 100,49 90,57 97,68 84,71 86,83 73,81 70,93 58,86 50,96 42,86 30,93 27,81 14,83 16,71 3,68 10,57 0,49 10,41 3,30 16,27 14,15 27,17 30,5 42,12"/>
        <circle cx="50" cy="49" r="33" fill="none" stroke="#C8E0F4" stroke-width="1.6" stroke-dasharray="2.5 2.5"/>
        <text x="50" y="49" text-anchor="middle" fill="#C8E0F4" font-family="Georgia, serif" font-weight="bold" font-size="22">{{ $percent }}%</text>
        <text x="50" y="63" text-anchor="middle" fill="#9DD1F1" font-family="Inter, sans-serif" font-weight="800" font-size="8.5" letter-spacing="0.8">DISCOUNT</text>
    </svg>
</div>
