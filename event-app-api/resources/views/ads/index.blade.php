@extends('layouts.redesign')

@section('title', 'Featured & Promoted Events — EventGo')
@section('meta_description', 'Explore featured and promoted events on EventGo.')

@section('content')
<section class="bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <x-badge variant="accent">Spotlight</x-badge>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[var(--eg-text)]">Featured &amp; Promoted Events</h1>
            <p class="mt-1 text-sm text-[var(--eg-text-secondary)]">
                Hand-picked and boosted events happening across EventGo.
            </p>
        </div>
        <x-button href="{{ route('promotion.select-event') }}" variant="primary" size="sm">
            Promote Your Event
        </x-button>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if(isset($ads) && $ads->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($ads as $event)
                @php
                    $isEventModel = isset($event->eventId);
                    $imgRaw = $isEventModel ? ($event->eventImage ?? null) : ($event->imageUrl ?? null);
                    $imgUrl = $imgRaw ? (str_starts_with($imgRaw, 'http') ? $imgRaw : asset($imgRaw)) : null;
                @endphp
                <x-event-card
                    :title="$isEventModel ? $event->eventTitle : ($event->title ?? 'Featured Event')"
                    :date="isset($event->startDate) ? \Carbon\Carbon::parse($event->startDate)->format('D, M j') : (isset($event->addDate) ? \Carbon\Carbon::parse($event->addDate)->format('M j, Y') : 'Featured')"
                    :venue="$event->city ?? ($event->address ?? 'EventGo Featured')"
                    :time="isset($event->startTime) ? \Carbon\Carbon::parse($event->startTime)->format('g:i A') : 'Spotlight'"
                    :price="isset($event->eventPrice) && $event->eventPrice > 0 ? 'From $' . number_format($event->eventPrice, 0) : 'Featured'"
                    :category="$event->category ?? 'Promoted'"
                    :image="$imgUrl"
                    :href="$isEventModel ? route('events.show', $event->eventId) : route('ads.show', $event->donationId)"
                    :featured="true"
                />
            @endforeach
        </div>

        @if($ads->hasPages())
            <div class="mt-10 flex items-center justify-center gap-2">
                @if($ads->onFirstPage())
                    <span class="px-4 py-2 text-sm font-medium rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text-muted)] border border-[var(--eg-border)]">Previous</span>
                @else
                    <a href="{{ $ads->previousPageUrl() }}" class="px-4 py-2 text-sm font-semibold rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text)] border border-[var(--eg-border)] hover:border-[var(--eg-primary)] transition">Previous</a>
                @endif
                <span class="px-4 py-2 text-sm font-semibold text-[var(--eg-text-secondary)]">
                    Page {{ $ads->currentPage() }} of {{ $ads->lastPage() }}
                </span>
                @if($ads->hasMorePages())
                    <a href="{{ $ads->nextPageUrl() }}" class="px-4 py-2 text-sm font-semibold rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text)] border border-[var(--eg-border)] hover:border-[var(--eg-primary)] transition">Next</a>
                @else
                    <span class="px-4 py-2 text-sm font-medium rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text-muted)] border border-[var(--eg-border)]">Next</span>
                @endif
            </div>
        @endif
    @else
        <x-card class="text-center py-16 space-y-3 max-w-lg mx-auto">
            <p class="text-lg font-bold text-[var(--eg-text)]">No featured promotions right now</p>
            <p class="text-sm text-[var(--eg-text-secondary)]">Boost your event to appear at the top of EventGo.</p>
            <div class="pt-2">
                <x-button href="{{ route('promotion.select-event') }}" variant="primary">Promote an Event</x-button>
            </div>
        </x-card>
    @endif
</section>
@endsection
