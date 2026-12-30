@extends('layouts.redesign')

@section('title', 'EventGo — Discover Events You\'ll Love')
@section('meta_description', 'Discover concerts, food festivals, sports, and local experiences near you on EventGo. Book tickets or host your own event.')

@section('content')
{{-- Flash Messages --}}
@if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="rounded-2xl bg-[var(--eg-success)] text-white px-5 py-3.5 text-sm font-medium shadow-[var(--eg-shadow-sm)]">
            {{ session('success') }}
        </div>
    </div>
@endif
@if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="rounded-2xl bg-[var(--eg-error)] text-white px-5 py-3.5 text-sm font-medium shadow-[var(--eg-shadow-sm)]">
            {{ session('error') }}
        </div>
    </div>
@endif

{{-- 1. Full-Bleed Eventbrite-Style Hero Banner --}}
<section class="relative overflow-hidden bg-[#0F1115]">
    {{-- Background Concert/Festival Image --}}
    <img
        src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1920&q=80"
        alt="Live event crowd"
        class="absolute inset-0 w-full h-full object-cover object-center opacity-55"
    >
    {{-- Rich gradient overlay for crisp text contrast --}}
    <div class="absolute inset-0 bg-gradient-to-b from-[#0F1115]/75 via-[#181A20]/70 to-[#0F1115]/90"></div>
    <div class="pointer-events-none absolute inset-0"
         style="background: radial-gradient(circle at 20% 25%, rgba(88, 76, 244, 0.35), transparent 50%), radial-gradient(circle at 80% 75%, rgba(255, 184, 0, 0.18), transparent 45%);">
    </div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28 text-center">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/15 text-white backdrop-blur-md border border-white/20 mb-5">
            <span class="w-2 h-2 rounded-full bg-[#FFB800]"></span>
            Concerts, festivals, sports &amp; local experiences
        </span>

        <h1 class="text-4xl sm:text-5xl lg:text-[58px] font-extrabold tracking-tight text-white leading-[1.08]">
            Discover events you'll love
        </h1>
        <p class="mt-4 text-base sm:text-lg text-white/80 max-w-2xl mx-auto">
            Find unforgettable live experiences near you, get instant QR tickets, or host your own event in minutes.
        </p>

        {{-- Floating Search Bar --}}
        <form action="{{ route('events.search') }}" method="GET"
              class="mt-8 sm:mt-10 bg-white p-2 rounded-2xl shadow-2xl flex flex-col md:flex-row items-stretch md:items-center gap-2 max-w-4xl mx-auto">
            <div class="flex-1 flex items-center gap-2.5 px-4 py-2.5 rounded-xl focus-within:bg-[#F8F9FA] transition">
                <svg class="w-5 h-5 shrink-0 text-[#6B7280]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search events, concerts, or artists"
                       class="w-full bg-transparent text-sm text-[#111827] placeholder:text-[#6B7280] focus:outline-none">
            </div>

            <div class="hidden md:block w-px h-8 bg-[#E5E7EB]"></div>

            <div class="md:w-48 flex items-center gap-2.5 px-4 py-2.5 rounded-xl focus-within:bg-[#F8F9FA] transition">
                <svg class="w-5 h-5 shrink-0 text-[#6B7280]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
                <input type="text" name="city" value="{{ request('city') }}" placeholder="Any city"
                       class="w-full bg-transparent text-sm text-[#111827] placeholder:text-[#6B7280] focus:outline-none">
            </div>

            <div class="hidden md:block w-px h-8 bg-[#E5E7EB]"></div>

            <div class="md:w-44 flex items-center gap-2 px-4 py-2.5 rounded-xl focus-within:bg-[#F8F9FA] transition">
                <svg class="w-5 h-5 shrink-0 text-[#6B7280]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                <select name="date" aria-label="Date filter"
                        class="w-full bg-transparent text-sm text-[#111827] focus:outline-none cursor-pointer">
                    <option value="">Any date</option>
                    <option value="today" @selected(request('date') === 'today')>Today</option>
                    <option value="weekend" @selected(request('date') === 'weekend')>This Weekend</option>
                    <option value="month" @selected(request('date') === 'month')>This Month</option>
                </select>
            </div>

            <x-button type="submit" variant="primary" size="lg" class="md:px-8 rounded-xl">
                Search
            </x-button>
        </form>

        {{-- Quick Filter Chips --}}
        <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
            @foreach([
                ['All Events', route('events.index')],
                ['Music', route('events.search', ['category' => 'Music'])],
                ['Food & Drink', route('events.search', ['category' => 'Food'])],
                ['Sports', route('events.search', ['category' => 'Sports'])],
                ['Business', route('events.search', ['category' => 'Business'])],
                ['Nightlife', route('events.search', ['category' => 'Nightlife'])],
            ] as [$chipLabel, $chipHref])
                <a href="{{ $chipHref }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/15 backdrop-blur-sm transition">
                    {{ $chipLabel }}
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Trust & Value Strip --}}
<section class="bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs sm:text-sm font-medium text-[var(--eg-text-secondary)]">
        <div class="flex items-center justify-center sm:justify-start gap-2">
            <span class="w-2 h-2 rounded-full bg-[#16A34A] shrink-0"></span>
            <span>Instant QR Tickets</span>
        </div>
        <div class="flex items-center justify-center sm:justify-start gap-2">
            <span class="w-2 h-2 rounded-full bg-[#FFB800] shrink-0"></span>
            <span>0% Fee on Free Events</span>
        </div>
        <div class="flex items-center justify-center sm:justify-start gap-2">
            <span class="w-2 h-2 rounded-full bg-[#584CF4] shrink-0"></span>
            <span>Secure PayPal Checkout</span>
        </div>
        <div class="flex items-center justify-center sm:justify-start gap-2">
            <span class="w-2 h-2 rounded-full bg-[#2563EB] shrink-0"></span>
            <span>Live on iOS &amp; Android</span>
        </div>
    </div>
</section>

{{-- 2. Explore Categories --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
    <h2 class="text-xl font-bold text-[var(--eg-text)] mb-5">Explore Categories</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        @foreach([
            ['Music', 'Music', 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z'],
            ['Food & Drink', 'Food', 'M12 6v6m0 0v6m0-6h6m-6 0H6'],
            ['Sports', 'Sports', 'M12 2a10 10 0 100 20 10 10 0 000-20zm0 0v20M2 12h20'],
            ['Business', 'Business', 'M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2'],
            ['Arts & Culture', 'Art', 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'],
            ['Nightlife', 'Nightlife', 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z'],
        ] as [$label, $query, $iconPath])
            <a href="{{ route('events.search', ['category' => $query]) }}"
               class="group flex items-center gap-3 px-4 py-3.5 bg-[var(--eg-surface)] rounded-2xl shadow-[var(--eg-shadow-sm)] ring-1 ring-black/5 [html[data-theme=dark]_&]:ring-white/10 hover:ring-[var(--eg-primary)] hover:-translate-y-0.5 transition-all duration-200">
                <span class="w-9 h-9 rounded-xl bg-[var(--eg-primary-tint)] text-[var(--eg-primary)] flex items-center justify-center shrink-0 group-hover:bg-[var(--eg-primary)] group-hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-[var(--eg-text)] truncate">{{ $label }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- 3. Featured / Promoted Events --}}
@if(isset($promotedEvents) && $promotedEvents->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2.5">
            <h2 class="text-2xl font-extrabold tracking-tight text-[var(--eg-text)]">Featured Events</h2>
            <x-badge variant="accent">Spotlight</x-badge>
        </div>
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-[var(--eg-primary)] hover:underline">
            View all &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($promotedEvents as $event)
            <x-event-card
                :title="$event->eventTitle"
                :date="\Carbon\Carbon::parse($event->startDate)->format('D, M j')"
                :venue="$event->city ?: ($event->address ?: 'Location TBA')"
                :time="$event->startTime ? \Carbon\Carbon::parse($event->startTime)->format('g:i A') : 'TBA'"
                :price="($event->eventPrice && $event->eventPrice > 0) ? 'From $' . number_format($event->eventPrice, 0) : 'Free'"
                :category="$event->category"
                :image="$event->eventImage ? asset($event->eventImage) : null"
                :href="route('events.show', $event->eventId)"
                :eventId="$event->eventId"
                :saved="in_array($event->eventId, $savedEventIds ?? [])"
                :featured="true"
            />
        @endforeach
    </div>
</section>
@endif

{{-- 4. Upcoming / Popular Events --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-extrabold tracking-tight text-[var(--eg-text)]">Upcoming Events</h2>
        <a href="{{ route('events.index') }}" class="text-sm font-semibold text-[var(--eg-primary)] hover:underline">
            View all events &rarr;
        </a>
    </div>

    @if(isset($upcomingEvents) && $upcomingEvents->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($upcomingEvents as $event)
                <x-event-card
                    :title="$event->eventTitle"
                    :date="\Carbon\Carbon::parse($event->startDate)->format('D, M j')"
                    :venue="$event->city ?: ($event->address ?: 'Location TBA')"
                    :time="$event->startTime ? \Carbon\Carbon::parse($event->startTime)->format('g:i A') : 'TBA'"
                    :price="($event->eventPrice && $event->eventPrice > 0) ? 'From $' . number_format($event->eventPrice, 0) : 'Free'"
                    :category="$event->category"
                    :image="$event->eventImage ? asset($event->eventImage) : null"
                    :href="route('events.show', $event->eventId)"
                    :eventId="$event->eventId"
                    :saved="in_array($event->eventId, $savedEventIds ?? [])"
                    :featured="($event->isPromoted ?? 0) == 1"
                />
            @endforeach
        </div>
    @else
        <x-card class="text-center py-14 space-y-3">
            <p class="text-lg font-bold text-[var(--eg-text)]">No upcoming events yet</p>
            <p class="text-sm text-[var(--eg-text-secondary)]">Be the first to host an event in your city.</p>
            <div class="pt-2">
                <x-button href="{{ route('events.create') }}" variant="primary">Create an Event</x-button>
            </div>
        </x-card>
    @endif
</section>

{{-- 5. Organizer CTA Band --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#584CF4] to-[#4A3DD1] px-6 sm:px-12 py-10 sm:py-12 shadow-[var(--eg-shadow-lg)] flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-3 max-w-xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#FFB800] text-[#111827]">
                0% fee on free events
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Host your event on EventGo
            </h2>
            <p class="text-sm sm:text-base text-white/85">
                Sell tickets, scan guests at the door with the mobile app, and get paid directly to PayPal.
            </p>
        </div>

        <a href="{{ route('events.create') }}"
           class="shrink-0 inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-white text-[#584CF4] font-bold text-sm shadow-md hover:bg-[#F8F9FA] active:scale-[0.98] transition">
            Start Selling Tickets
        </a>
    </div>
</section>
@endsection
