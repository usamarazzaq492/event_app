@props([
    'variant' => 'primary', // primary, secondary, ghost, danger
    'size' => 'md',         // sm, md, lg
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--eg-primary)] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs rounded-[var(--eg-radius-sm)]',
        'md' => 'px-5 py-2.5 text-sm rounded-[var(--eg-radius-md)]',
        'lg' => 'px-6 py-3.5 text-base rounded-[var(--eg-radius-md)]',
    ];

    $variants = [
        'primary'   => 'bg-[var(--eg-primary)] text-white hover:bg-[var(--eg-primary-hover)] shadow-[var(--eg-shadow-sm)] active:scale-[0.98]',
        'secondary' => 'bg-[var(--eg-surface)] text-[var(--eg-text)] border border-[var(--eg-border)] hover:bg-[var(--eg-bg)] shadow-[var(--eg-shadow-sm)]',
        'ghost'     => 'bg-transparent text-[var(--eg-text)] hover:bg-[var(--eg-primary-tint)] hover:text-[var(--eg-primary)]',
        'danger'    => 'bg-[var(--eg-error)] text-white hover:opacity-90 shadow-[var(--eg-shadow-sm)]',
    ];

    $classes = $base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
