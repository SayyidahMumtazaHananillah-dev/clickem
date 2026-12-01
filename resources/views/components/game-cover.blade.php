@props(['variant' => 1, 'class' => 'w-full h-full', 'slice' => false, 'src' => null])

@php
    $aspect = $slice ? 'xMidYMid slice' : 'xMidYMid meet';
@endphp

@if($src)
<img src="{{ $src }}" alt="Game Cover" {{ $attributes->merge(['class' => $class . ' object-cover']) }}>
@elseif((int)$variant === 1)
<svg viewBox="0 0 400 225" preserveAspectRatio="{{ $aspect }}" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="400" height="225" fill="#07192D"/>
    <path d="M0 165L85 95L165 155L255 110L340 160L400 135V225H0V165Z" fill="#0C2947"/>
    <circle cx="305" cy="65" r="32" fill="#0095FF"/>
    <path d="M25 182H135L190 132H365" stroke="#5EEAD4" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M60 200H210L260 155H385" stroke="#E11D48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
    <circle cx="190" cy="132" r="6" fill="#FFFFFF"/>
    <circle cx="260" cy="155" r="6" fill="#FFFFFF"/>
</svg>
@elseif((int)$variant === 2)
<svg viewBox="0 0 400 225" preserveAspectRatio="{{ $aspect }}" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="400" height="225" fill="#07182B"/>
    <circle cx="52" cy="48" r="2.5" fill="#7DD3FC"/>
    <circle cx="348" cy="175" r="3" fill="#38BDF8"/>
    <circle cx="315" cy="42" r="2" fill="#94A3B8"/>
    <ellipse cx="200" cy="112" rx="145" ry="44" transform="rotate(-14 200 112)" stroke="#38BDF8" stroke-width="1.5" stroke-opacity="0.55"/>
    <ellipse cx="200" cy="112" rx="108" ry="30" transform="rotate(-14 200 112)" stroke="#7DD3FC" stroke-width="3"/>
    <circle cx="200" cy="112" r="28" fill="#0095FF"/>
    <circle cx="294" cy="78" r="6.5" fill="#FFFFFF"/>
    <circle cx="96" cy="132" r="4.5" fill="#E11D48"/>
</svg>
@elseif((int)$variant === 3)
<svg viewBox="0 0 400 225" preserveAspectRatio="{{ $aspect }}" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="400" height="225" fill="#071B30"/>
    <path d="M0 175C80 162 150 185 230 172C300 160 350 178 400 168V225H0V175Z" fill="#0A2540"/>
    <path d="M200 72L0 35V120L200 84V72Z" fill="#0084FF" fill-opacity="0.24"/>
    <path d="M188 188L195 82H209L216 188H188Z" fill="#F8FAFC"/>
    <path d="M193 114H211L212 128H192L193 114Z" fill="#E11D48"/>
    <circle cx="202" cy="76" r="8" fill="#0095FF"/>
</svg>
@else
<svg viewBox="0 0 400 225" preserveAspectRatio="{{ $aspect }}" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="400" height="225" fill="#07182B"/>
    <circle cx="322" cy="64" r="26" fill="#0095FF"/>
    <path d="M20 200L110 72L210 200H20Z" fill="#E11D48"/>
    <path d="M85 200L148 118L225 200H85Z" fill="#0B2239"/>
    <path d="M185 200L275 88L375 200H185Z" fill="#E11D48" fill-opacity="0.9"/>
    <path d="M210 200L288 128L380 200H210Z" fill="#0C2947"/>
</svg>
@endif
