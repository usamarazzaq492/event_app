@extends('layouts.redesign')

@section('title', 'EventGo Design System & Styleguide')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[var(--eg-border)] pb-6">
        <div>
            <x-badge variant="tint">W1 Foundation</x-badge>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight">EventGo Design System</h1>
            <p class="mt-1 text-sm text-[var(--eg-text-secondary)]">
                Shared brand tokens, SVG logos, and Blade components. Click the sun icon in the navbar to preview Dark Mode.
            </p>
        </div>
        <x-button onclick="window.egToggleTheme()" variant="secondary" size="sm">Toggle Light / Dark</x-button>
    </div>

    {{-- Logos --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold">1. Brand Logos (SVG)</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <x-card class="flex flex-col items-center justify-center gap-3 bg-[#181A20]">
                <img src="{{ asset('brand/logo-mark.svg') }}" alt="App Mark" class="h-14 w-auto">
                <span class="text-xs text-[#9CA3AF]">App Icon Mark</span>
            </x-card>
            <x-card class="flex flex-col items-center justify-center gap-3 bg-white">
                <img src="{{ asset('brand/logo-lockup-light.svg') }}" alt="Light Lockup" class="h-10 w-auto">
                <span class="text-xs text-[#6B7280]">Light Lockup</span>
            </x-card>
            <x-card class="flex flex-col items-center justify-center gap-3 bg-[#181A20]">
                <img src="{{ asset('brand/logo-lockup-dark.svg') }}" alt="Dark Lockup" class="h-10 w-auto">
                <span class="text-xs text-[#9CA3AF]">Dark Lockup</span>
            </x-card>
            <x-card class="flex flex-col items-center justify-center gap-3 bg-[#584CF4]">
                <img src="{{ asset('brand/logo-lockup-white.svg') }}" alt="White Lockup" class="h-10 w-auto">
                <span class="text-xs text-white/80">White on Violet</span>
            </x-card>
        </div>
    </section>

    {{-- Colors --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold">2. Color Palette</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach([
                ['Primary', '#584CF4', 'text-white'],
                ['Primary Hover', '#4A3DD1', 'text-white'],
                ['Accent Gold', '#FFB800', 'text-[#111827]'],
                ['Scaffold BG', '#F8F9FA', 'text-[#111827]'],
                ['Dark Surface', '#181A20', 'text-white'],
                ['Success', '#16A34A', 'text-white'],
            ] as [$name, $hex, $txt])
                <div class="rounded-[var(--eg-radius-md)] overflow-hidden border border-[var(--eg-border)] shadow-[var(--eg-shadow-sm)]">
                    <div class="h-20 flex items-end p-3 font-mono text-xs font-bold {{ $txt }}" style="background: {{ $hex }}">{{ $hex }}</div>
                    <div class="p-2.5 bg-[var(--eg-surface)] text-xs font-semibold">{{ $name }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Buttons & Badges --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold">3. Buttons &amp; Badges</h2>
        <x-card class="space-y-6">
            <div class="flex flex-wrap items-center gap-3">
                <x-button variant="primary">Primary Action</x-button>
                <x-button variant="secondary">Secondary</x-button>
                <x-button variant="ghost">Ghost</x-button>
                <x-button variant="danger">Delete Event</x-button>
                <x-button variant="primary" size="sm">Small</x-button>
                <x-button variant="primary" size="lg">Large CTA</x-button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-badge variant="primary">Primary</x-badge>
                <x-badge variant="tint">Music</x-badge>
                <x-badge variant="accent">0% Fee on Free Events</x-badge>
                <x-badge variant="success">Confirmed</x-badge>
                <x-badge variant="warning">Few Tickets Left</x-badge>
                <x-badge variant="danger">Sold Out</x-badge>
                <x-badge variant="neutral">Draft</x-badge>
            </div>
        </x-card>
    </section>

    {{-- Inputs --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold">4. Form Inputs</h2>
        <x-card class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-input label="Event Title" name="demo_title" placeholder="Sunset Indie Music Fest" hint="Clear titles get 2x more clicks." />
            <x-input label="Email Address" name="demo_email" type="email" placeholder="you@eventgo-live.com" />
            <x-input label="Ticket Price" name="demo_price" placeholder="$49.00" error="Price must be at least $0." />
        </x-card>
    </section>

    {{-- Event Cards --}}
    <section class="space-y-4">
        <h2 class="text-xl font-bold">5. Event Cards</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-event-card
                title="Sunset Jazz & Rock Festival"
                date="FRI, OCT 18"
                venue="The Fillmore, San Francisco"
                time="7:30 PM"
                price="From $35"
                category="Music"
                rating="4.9"
                :featured="true"
                image="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=900&q=80"
            />
            <x-event-card
                title="SF Gourmet Food & Wine Tasting"
                date="SAT, OCT 19"
                venue="Fort Mason Center, San Francisco"
                time="1:00 PM"
                price="From $65"
                category="Food & Drink"
                rating="4.8"
                spotsLeft="Only 8 left"
                image="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=900&q=80"
            />
            <x-event-card
                title="Community Tech & Founders Meetup"
                date="SUN, OCT 20"
                venue="Downtown Innovation Hub"
                time="6:00 PM"
                price="Free"
                category="Business"
                rating="4.7"
                image="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80"
            />
        </div>
    </section>
</div>
@endsection
