@props(['variant' => 1, 'class' => 'w-full h-full'])

@if((int)$variant === 1)
<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="64" height="64" rx="14" fill="#07192D"/>
    <circle cx="44" cy="20" r="10" fill="#0095FF"/>
    <path d="M10 42H26L34 30H54" stroke="#5EEAD4" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M14 50H34L42 40H54" stroke="#E11D48" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
@elseif((int)$variant === 2)
<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="64" height="64" rx="14" fill="#07182B"/>
    <ellipse cx="32" cy="32" rx="22" ry="9" transform="rotate(-20 32 32)" stroke="#7DD3FC" stroke-width="3"/>
    <circle cx="32" cy="32" r="10" fill="#0095FF"/>
    <circle cx="49" cy="22" r="3" fill="#FFFFFF"/>
</svg>
@elseif((int)$variant === 3)
<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="64" height="64" rx="14" fill="#071B30"/>
    <path d="M32 18L8 10V28L32 22V18Z" fill="#0084FF" fill-opacity="0.35"/>
    <path d="M26 52L29 20H35L38 52H26Z" fill="#F8FAFC"/>
    <path d="M28 30H36L36.5 36H27.5L28 30Z" fill="#E11D48"/>
    <circle cx="32" cy="18" r="4" fill="#0095FF"/>
</svg>
@else
<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }}>
    <rect width="64" height="64" rx="14" fill="#07182B"/>
    <circle cx="48" cy="18" r="7" fill="#0095FF"/>
    <path d="M8 50L24 22L40 50H8Z" fill="#E11D48"/>
    <path d="M28 50L42 26L56 50H28Z" fill="#BE123C"/>
</svg>
@endif
