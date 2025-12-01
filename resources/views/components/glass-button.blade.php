@props([
    'variant' => 'default', // 'default', 'solid', 'outline'
    'size' => 'md', // 'sm', 'md', 'lg'
    'href' => null,
    'type' => 'button'
])

@php
    $baseClasses = 'backdrop-blur-sm border border-white/40 rounded-lg font-semibold transition-all duration-300 cursor-pointer inline-flex items-center justify-center';

    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-6 py-3 text-lg',
        default => 'px-4 py-2 text-base'
    };

    $variantClasses = match($variant) {
        'solid' => 'bg-batik-blue text-white border-batik-blue/30 hover:bg-[#0d3a66] hover:shadow-lg',
        'outline' => 'bg-transparent text-batik-blue border-batik-blue hover:bg-batik-blue/20',
        default => 'bg-white/25 text-batik-blue hover:bg-white/40 hover:shadow-lg'
    };

    $classes = $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses;

    $isLink = $href !== null;
@endphp

@if ($isLink)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => $type, 'class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif