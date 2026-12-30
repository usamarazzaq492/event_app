@extends('layouts.redesign')

@section('title', ($ad->title ?? 'Featured Ad') . ' — EventGo')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <nav class="flex items-center gap-2 text-xs font-medium text-[var(--eg-text-secondary)]">
        <a href="{{ route('home') }}" class="hover:text-[var(--eg-primary)]">Home</a>
        <span>/</span>
        <a href="{{ route('ads.index') }}" class="hover:text-[var(--eg-primary)]">Featured</a>
    </nav>

    @if(!empty($ad->imageUrl))
        <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-[var(--eg-surface)] shadow-[var(--eg-shadow-md)]">
            <img src="{{ str_starts_with($ad->imageUrl, 'http') ? $ad->imageUrl : asset($ad->imageUrl) }}"
                 alt="{{ $ad->title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <x-card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-badge variant="accent">Featured Spotlight</x-badge>
            @if(!empty($ad->addDate))
                <span class="text-xs text-[var(--eg-text-secondary)]">
                    Posted {{ \Carbon\Carbon::parse($ad->addDate)->format('M j, Y') }}
                </span>
            @endif
        </div>

        <h1 class="text-3xl font-extrabold tracking-tight text-[var(--eg-text)]">{{ $ad->title }}</h1>

        @if(!empty($ad->userName))
            <p class="text-sm font-medium text-[var(--eg-text-secondary)]">By {{ $ad->userName }}</p>
        @endif

        <div class="pt-2 text-sm sm:text-base leading-relaxed text-[var(--eg-text-secondary)] whitespace-pre-line">
            {{ $ad->description }}
        </div>

        <div class="pt-4 border-t border-[var(--eg-border)] flex flex-wrap items-center justify-between gap-3">
            <x-button href="{{ route('events.index') }}" variant="primary" size="sm">Browse All Events</x-button>

            @if(Auth::check() && (int) Auth::id() === (int) ($ad->userId ?? 0))
                <div class="flex items-center gap-2">
                    <x-button href="{{ route('ads.edit', $ad->donationId) }}" variant="secondary" size="sm">Edit</x-button>
                    <form method="POST" action="{{ route('ads.destroy', $ad->donationId) }}" onsubmit="return confirm('Delete this featured ad?')">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" size="sm">Delete</x-button>
                    </form>
                </div>
            @endif
        </div>
    </x-card>
</div>
@endsection
