@props([
    'variant' => 'primary', // primary, accent, success, warning, danger, neutral
])

@php
    $variants = [
        'primary' => 'bg-[var(--eg-primary)] text-white',
        'tint'    => 'bg-[var(--eg-primary-tint)] text-[var(--eg-primary)]',
        'accent'  => 'bg-[var(--eg-accent)] text-[#111827]',
        'success' => 'bg-[var(--eg-success)] text-white',
        'warning' => 'bg-[var(--eg-warning)] text-white',
        'danger'  => 'bg-[var(--eg-error)] text-white',
        'neutral' => 'bg-[var(--eg-bg)] text-[var(--eg-text-secondary)] border border-[var(--eg-border)]',
    ];
    $classes = 'inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
