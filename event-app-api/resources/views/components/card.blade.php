@props([
    'hover' => false,
    'padding' => 'p-6',
])

@php
    $classes = 'bg-[var(--eg-surface)] rounded-[var(--eg-radius-md)] shadow-[var(--eg-shadow-sm)] border border-[var(--eg-border)]/60 ' . $padding;
    if ($hover) {
        $classes .= ' transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[var(--eg-shadow-md)]';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
