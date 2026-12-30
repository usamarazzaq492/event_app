@extends('layouts.redesign')

@php
    $heroImg = $event->eventImage
        ? (str_starts_with($event->eventImage, 'http') ? $event->eventImage : asset($event->eventImage))
        : null;
    $startDateObj = \Carbon\Carbon::parse($event->startDate);
    $startTimeFormatted = $event->startTime ? \Carbon\Carbon::parse($event->startTime)->format('g:i A') : 'TBA';
    $endTimeFormatted = $event->endTime ? \Carbon\Carbon::parse($event->endTime)->format('g:i A') : null;
    $generalPrice = (float) ($event->eventPrice ?? 0);
    $vipPrice = isset($event->vipPrice) && $event->vipPrice > 0 ? (float) $event->vipPrice : null;
    $fullLocation = trim(($event->address ? $event->address . ', ' : '') . ($event->city ?? ''));
@endphp

@section('title', $event->eventTitle . ' — EventGo')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 155))
@section('og_type', 'event')

@push('head')
    @if($heroImg)
        <meta property="og:image" content="{{ $heroImg }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $event->eventTitle,
        'startDate' => $startDateObj->toIso8601String(),
        'eventAttendanceMode' => $event->live_stream_url ? 'https://schema.org/MixedEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
        'eventStatus' => 'https://schema.org/EventScheduled',
        'location' => [
            '@type' => 'Place',
            'name' => $event->address ?: ($event->city ?: 'Venue TBA'),
            'address' => $fullLocation ?: 'TBA',
        ],
        'image' => $heroImg ? [$heroImg] : [],
        'description' => \Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 300),
        'offers' => [
            '@type' => 'Offer',
            'price' => $generalPrice,
            'priceCurrency' => 'USD',
            'availability' => 'https://schema.org/InStock',
            'url' => url()->current(),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-xs font-medium text-[var(--eg-text-secondary)] mb-5">
        <a href="{{ route('home') }}" class="hover:text-[var(--eg-primary)]">Home</a>
        <span>/</span>
        <a href="{{ route('events.index') }}" class="hover:text-[var(--eg-primary)]">Events</a>
        @if($event->category)
            <span>/</span>
            <a href="{{ route('events.search', ['category' => $event->category]) }}" class="hover:text-[var(--eg-primary)]">{{ $event->category }}</a>
        @endif
    </nav>

    {{-- Owner Quick-Bar --}}
    @if(isset($isOwner) && $isOwner)
        <div class="mb-6 p-4 rounded-2xl bg-[var(--eg-primary-tint)] border border-[var(--eg-primary)]/20 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm font-semibold text-[var(--eg-primary)]">
                <span>Organizer Controls</span>
                @if(isset($promotionStatus) && $promotionStatus['isActive'])
                    <x-badge variant="accent">
                        {{ ucfirst($promotionStatus['package']) }} ({{ $promotionStatus['daysRemaining'] }}d left)
                    </x-badge>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-button href="{{ route('events.edit', $event->eventId) }}" variant="secondary" size="sm">Edit Event</x-button>
                <x-button href="{{ route('payment-qr.show', $event->eventId) }}" variant="secondary" size="sm">Payment QR</x-button>
                @if(!(isset($promotionStatus) && $promotionStatus['isActive']))
                    <x-button href="{{ route('promotion.show', $event->eventId) }}" variant="primary" size="sm">Promote Event</x-button>
                @endif
            </div>
        </div>
    @endif

    {{-- Main 2-Column Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        {{-- Left Column (2/3) --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Hero Image --}}
            <div class="relative aspect-[16/9] rounded-3xl overflow-hidden bg-[var(--eg-surface)] shadow-[var(--eg-shadow-md)]">
                @if($heroImg)
                    <img src="{{ $heroImg }}" alt="{{ $event->eventTitle }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#584CF4]/20 to-[#FFB800]/20">
                        <img src="{{ asset('brand/logo-mark.svg') }}" alt="EventGo" class="h-16 opacity-40">
                    </div>
                @endif

                <div class="absolute top-4 left-4 flex items-center gap-2">
                    @if($event->category)
                        <x-badge variant="primary">{{ $event->category }}</x-badge>
                    @endif
                    @if(($event->isPromoted ?? 0) == 1)
                        <x-badge variant="accent">Featured</x-badge>
                    @endif
                </div>
            </div>

            {{-- Title & Meta --}}
            <div class="space-y-3">
                <p class="text-sm font-bold uppercase tracking-wider text-[var(--eg-primary)]">
                    {{ $startDateObj->format('l, F j, Y') }} &bull; {{ $startTimeFormatted }}
                </p>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)] leading-tight">
                    {{ $event->eventTitle }}
                </h1>
            </div>

            {{-- Date & Location Info Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-card padding="p-5" class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[var(--eg-primary-tint)] text-[var(--eg-primary)] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[var(--eg-text-secondary)]">Date &amp; Time</p>
                        <p class="text-sm font-bold text-[var(--eg-text)]">{{ $startDateObj->format('D, M j, Y') }}</p>
                        <p class="text-xs text-[var(--eg-text-secondary)]">
                            {{ $startTimeFormatted }}{{ $endTimeFormatted ? ' – ' . $endTimeFormatted : '' }}
                        </p>
                        <a href="{{ route('events.calendar', $event->eventId) }}"
                           class="inline-flex items-center gap-1 pt-1 text-xs font-semibold text-[var(--eg-primary)] hover:underline">
                            + Add to Calendar (.ics)
                        </a>
                    </div>
                </x-card>

                <x-card padding="p-5" class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[var(--eg-primary-tint)] text-[var(--eg-primary)] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[var(--eg-text-secondary)]">Location</p>
                        <p class="text-sm font-bold text-[var(--eg-text)]">{{ $event->address ?: 'Venue TBA' }}</p>
                        @if($event->city)
                            <p class="text-xs text-[var(--eg-text-secondary)]">{{ $event->city }}</p>
                        @endif
                        @if($fullLocation)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($fullLocation) }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 pt-1 text-xs font-semibold text-[var(--eg-primary)] hover:underline">
                                View on Google Maps &rarr;
                            </a>
                        @endif
                    </div>
                </x-card>
            </div>

            {{-- About This Event --}}
            <x-card class="space-y-3">
                <h2 class="text-xl font-bold text-[var(--eg-text)]">About this event</h2>
                <div class="text-sm sm:text-base leading-relaxed text-[var(--eg-text-secondary)] whitespace-pre-line">
                    {{ $event->description }}
                </div>
            </x-card>

            {{-- Live Stream Banner (if present) --}}
            @if(!empty($event->live_stream_url))
                <x-card class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-[var(--eg-primary)]/30">
                    <div>
                        <x-badge variant="danger">Live Stream Available</x-badge>
                        <p class="mt-2 text-sm font-semibold text-[var(--eg-text)]">Join this event online from anywhere.</p>
                    </div>
                    <x-button href="{{ $event->live_stream_url }}" target="_blank" rel="noopener noreferrer" variant="primary" size="sm">
                        Watch Live Stream
                    </x-button>
                </x-card>
            @endif

            {{-- Organizer Card --}}
            @if($event->user)
                <x-card class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-full bg-[var(--eg-primary-tint)] text-[var(--eg-primary)] font-extrabold flex items-center justify-center text-base shrink-0">
                            {{ strtoupper(substr($event->user->name ?? 'E', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-medium text-[var(--eg-text-secondary)]">Organized by</p>
                            <p class="text-base font-bold text-[var(--eg-text)]">{{ $event->user->name ?? 'EventGo Organizer' }}</p>
                        </div>
                    </div>
                    <x-button href="{{ route('events.search', ['q' => $event->user->name ?? '']) }}" variant="secondary" size="sm">
                        More Events
                    </x-button>
                </x-card>
            @endif
        </div>

        {{-- Right Column (1/3 — Sticky Ticket Box) --}}
        <aside class="lg:sticky lg:top-24 space-y-4">
            <x-card class="space-y-5 shadow-[var(--eg-shadow-md)]">
                <div class="flex items-baseline justify-between border-b border-[var(--eg-border)] pb-4">
                    <div>
                        <p class="text-xs font-medium text-[var(--eg-text-secondary)]">Tickets from</p>
                        <p class="text-3xl font-extrabold text-[var(--eg-text)]">
                            {{ $generalPrice > 0 ? '$' . number_format($generalPrice, 2) : 'Free' }}
                        </p>
                    </div>
                    <x-badge variant="success">Available</x-badge>
                </div>

                @auth
                    <form action="{{ route('events.book', $event->eventId) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label for="ticket_type" class="block text-xs font-semibold uppercase tracking-wide text-[var(--eg-text-secondary)]">Ticket Type</label>
                            <select id="ticket_type" name="ticket_type"
                                    class="w-full px-3.5 py-2.5 text-sm font-medium bg-[var(--eg-bg)] text-[var(--eg-text)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">
                                <option value="general">General Admission — {{ $generalPrice > 0 ? '$' . number_format($generalPrice, 2) : 'Free' }}</option>
                                @if($vipPrice)
                                    <option value="vip">VIP Access — ${{ number_format($vipPrice, 2) }}</option>
                                @endif
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="quantity" class="block text-xs font-semibold uppercase tracking-wide text-[var(--eg-text-secondary)]">Quantity</label>
                            <select id="quantity" name="quantity"
                                    class="w-full px-3.5 py-2.5 text-sm font-medium bg-[var(--eg-bg)] text-[var(--eg-text)] rounded-xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ \Illuminate\Support\Str::plural('ticket', $i) }}</option>
                                @endfor
                            </select>
                        </div>

                        <x-button type="submit" variant="primary" size="lg" class="w-full">
                            Get Tickets
                        </x-button>
                    </form>
                @else
                    <x-button href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}" variant="primary" size="lg" class="w-full">
                        Sign In to Get Tickets
                    </x-button>
                @endauth

                <p class="text-[11px] text-center text-[var(--eg-text-secondary)]">
                    Instant QR ticket delivery &bull; Secure PayPal checkout
                </p>

                {{-- Save & Share Actions --}}
                <div class="pt-3 border-t border-[var(--eg-border)] grid grid-cols-2 gap-2.5">
                    <button type="button"
                            onclick="window.egToggleSave && window.egToggleSave({{ (int) $event->eventId }}, this)"
                            aria-pressed="{{ ($isSaved ?? false) ? 'true' : 'false' }}"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-[var(--eg-border)] hover:bg-[var(--eg-bg)] {{ ($isSaved ?? false) ? 'text-[#DC2626]' : 'text-[var(--eg-text)]' }} transition cursor-pointer">
                        <svg class="w-4 h-4" fill="{{ ($isSaved ?? false) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                        Save
                    </button>

                    <button type="button"
                            onclick="navigator.clipboard?.writeText(window.location.href).then(() => { this.textContent = 'Link Copied!'; setTimeout(() => this.textContent = 'Share Link', 1800); })"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-[var(--eg-border)] text-[var(--eg-text)] hover:bg-[var(--eg-bg)] transition cursor-pointer">
                        Share Link
                    </button>
                </div>
            </x-card>
        </aside>
    </div>

    {{-- Similar Events --}}
    @if(isset($similarEvents) && $similarEvents->isNotEmpty())
        <section class="mt-16 pt-10 border-t border-[var(--eg-border)]">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-extrabold tracking-tight text-[var(--eg-text)]">Similar Events</h2>
                <a href="{{ route('events.index') }}" class="text-sm font-semibold text-[var(--eg-primary)] hover:underline">
                    Browse all &rarr;
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($similarEvents as $sim)
                    <x-event-card
                        :title="$sim->eventTitle"
                        :date="\Carbon\Carbon::parse($sim->startDate)->format('D, M j')"
                        :venue="$sim->city ?: ($sim->address ?: 'Location TBA')"
                        :time="$sim->startTime ? \Carbon\Carbon::parse($sim->startTime)->format('g:i A') : 'TBA'"
                        :price="($sim->eventPrice && $sim->eventPrice > 0) ? 'From $' . number_format($sim->eventPrice, 0) : 'Free'"
                        :category="$sim->category"
                        :image="$sim->eventImage ? (str_starts_with($sim->eventImage, 'http') ? $sim->eventImage : asset($sim->eventImage)) : null"
                        :href="route('events.show', $sim->eventId)"
                        :eventId="$sim->eventId"
                    />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
