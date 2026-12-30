@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'error' => null,
    'hint' => null,
])

<div class="space-y-1.5">
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-[var(--eg-text)]">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        @if($name) name="{{ $name }}" id="{{ $name }}" @endif
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-2.5 text-sm bg-[var(--eg-surface)] text-[var(--eg-text)] placeholder:text-[var(--eg-text-muted)] rounded-[var(--eg-radius-md)] border ' .
                ($error ? 'border-[var(--eg-error)] focus:ring-[var(--eg-error)]' : 'border-[var(--eg-border)] focus:border-[var(--eg-primary)] focus:ring-[var(--eg-primary)]') .
                ' focus:outline-none focus:ring-2 focus:ring-offset-0 transition'
        ]) }}
    />

    @if($error)
        <p class="text-xs font-medium text-[var(--eg-error)]">{{ $error }}</p>
    @elseif($hint)
        <p class="text-xs text-[var(--eg-text-secondary)]">{{ $hint }}</p>
    @endif
</div>
