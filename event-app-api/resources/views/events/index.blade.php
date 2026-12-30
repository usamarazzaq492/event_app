@extends('layouts.redesign')

@section('title', 'Browse Events — EventGo')
@section('meta_description', 'Browse and filter upcoming concerts, food festivals, sports, and local experiences on EventGo.')

@section('content')
@php
    $hasFilters = request()->anyFilled(['q', 'city', 'category', 'date', 'price']);
@endphp

{{-- Page Header + Sticky Filter Bar --}}
<section class="bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-[var(--eg-text)]">Browse Events</h1>
                <p class="mt-1 text-sm text-[var(--eg-text-secondary)]">
                    {{ number_format($events->total()) }} {{ \Illuminate\Support\Str::plural('event', $events->total()) }} available
                </p>
            </div>
            <x-button href="{{ route('events.create') }}" variant="primary" size="sm">
                + Create Event
            </x-button>
        </div>

        {{-- Filter Form --}}
        <form action="{{ route('events.search') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search events..."
                   class="lg:col-span-2 px-4 py-2.5 text-sm bg-[var(--eg-bg)] text-[var(--eg-text)] placeholder:text-[var(--eg-text-muted)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">

            <input type="text" name="city" value="{{ request('city') }}" placeholder="City or state"
                   class="px-4 py-2.5 text-sm bg-[var(--eg-bg)] text-[var(--eg-text)] placeholder:text-[var(--eg-text-muted)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">

            <select name="category" aria-label="Category"
                    class="px-3.5 py-2.5 text-sm bg-[var(--eg-bg)] text-[var(--eg-text)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)] cursor-pointer">
                <option value="">All Categories</option>
                @foreach(['Music', 'Food', 'Sports', 'Business', 'Art', 'Nightlife', 'Community', 'Health'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="date" aria-label="Date"
                    class="px-3.5 py-2.5 text-sm bg-[var(--eg-bg)] text-[var(--eg-text)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)] cursor-pointer">
                <option value="">Any Date</option>
                <option value="today" @selected(request('date') === 'today')>Today</option>
                <option value="weekend" @selected(request('date') === 'weekend')>This Weekend</option>
                <option value="month" @selected(request('date') === 'month')>This Month</option>
            </select>

            <x-button type="submit" variant="primary" class="rounded-xl">
                Filter
            </x-button>

            {{-- Second Row: Price + Sort --}}
            <div class="sm:col-span-2 lg:col-span-6 flex flex-wrap items-center justify-between gap-3 pt-2">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach([
                        '' => 'All Prices',
                        'free' => 'Free',
                        'paid' => 'Paid',
                        'under25' => 'Under $25',
                        'under50' => 'Under $50',
                    ] as $val => $label)
                        @php $active = request('price', '') === $val; @endphp
                        <a href="{{ request()->fullUrlWithQuery(['price' => $val ?: null, 'page' => null]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $active ? 'bg-[var(--eg-primary)] text-white shadow-sm' : 'bg-[var(--eg-bg)] text-[var(--eg-text-secondary)] hover:text-[var(--eg-text)] border border-[var(--eg-border)]' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    @if($hasFilters)
                        <a href="{{ route('events.index') }}"
                           class="px-3 py-1.5 text-xs font-semibold text-[var(--eg-error)] hover:underline">
                            Clear all
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 text-xs text-[var(--eg-text-secondary)]">
                    <label for="eg-sort" class="font-medium">Sort:</label>
                    <select id="eg-sort" name="sort" onchange="this.form.submit()"
                            class="px-3 py-1.5 text-xs font-semibold bg-[var(--eg-bg)] text-[var(--eg-text)] rounded-lg border border-[var(--eg-border)] focus:outline-none cursor-pointer">
                        <option value="featured" @selected(request('sort', 'featured') === 'featured')>Featured</option>
                        <option value="soonest" @selected(request('sort') === 'soonest')>Soonest</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- Events Grid --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($events->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <x-event-card
                    :title="$event->eventTitle"
                    :date="\Carbon\Carbon::parse($event->startDate)->format('D, M j')"
                    :venue="$event->city ?: ($event->address ?: 'Location TBA')"
                    :time="$event->startTime ? \Carbon\Carbon::parse($event->startTime)->format('g:i A') : 'TBA'"
                    :price="($event->eventPrice && $event->eventPrice > 0) ? 'From $' . number_format($event->eventPrice, 0) : 'Free'"
                    :category="$event->category"
                    :image="$event->eventImage ? (str_starts_with($event->eventImage, 'http') ? $event->eventImage : asset($event->eventImage)) : null"
                    :href="route('events.show', $event->eventId)"
                    :eventId="$event->eventId"
                    :saved="in_array($event->eventId, $savedEventIds ?? [])"
                    :featured="($event->isPromoted ?? 0) == 1"
                />
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($events->hasPages())
            <div class="mt-10 flex items-center justify-center gap-2">
                @if($events->onFirstPage())
                    <span class="px-4 py-2 text-sm font-medium rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text-muted)] border border-[var(--eg-border)]">Previous</span>
                @else
                    <a href="{{ $events->previousPageUrl() }}" class="px-4 py-2 text-sm font-semibold rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text)] border border-[var(--eg-border)] hover:border-[var(--eg-primary)] transition">Previous</a>
                @endif

                <span class="px-4 py-2 text-sm font-semibold text-[var(--eg-text-secondary)]">
                    Page {{ $events->currentPage() }} of {{ $events->lastPage() }}
                </span>

                @if($events->hasMorePages())
                    <a href="{{ $events->nextPageUrl() }}" class="px-4 py-2 text-sm font-semibold rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text)] border border-[var(--eg-border)] hover:border-[var(--eg-primary)] transition">Next</a>
                @else
                    <span class="px-4 py-2 text-sm font-medium rounded-xl bg-[var(--eg-surface)] text-[var(--eg-text-muted)] border border-[var(--eg-border)]">Next</span>
                @endif
            </div>
        @endif
    @else
        <x-card class="text-center py-16 space-y-3 max-w-lg mx-auto">
            <p class="text-lg font-bold text-[var(--eg-text)]">No matching events found</p>
            <p class="text-sm text-[var(--eg-text-secondary)]">
                Try adjusting your search, city, or price filters — or explore all upcoming events.
            </p>
            <div class="pt-3 flex items-center justify-center gap-3">
                <x-button href="{{ route('events.index') }}" variant="secondary">Clear Filters</x-button>
                <x-button href="{{ route('events.create') }}" variant="primary">Create an Event</x-button>
            </div>
        </x-card>
    @endif
</section>
@endsection
