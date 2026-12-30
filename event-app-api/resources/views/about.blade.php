@extends('layouts.redesign')

@section('title', 'About — EventGo')
@section('meta_description', 'Learn how EventGo connects attendees with unforgettable live experiences and empowers event organizers with transparent, mobile-first ticketing.')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="pointer-events-none absolute inset-0 opacity-50"
         style="background: radial-gradient(circle at 15% 25%, rgba(88, 76, 244, 0.14), transparent 45%), radial-gradient(circle at 85% 75%, rgba(255, 184, 0, 0.14), transparent 45%);">
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 text-center space-y-5">
        <x-badge variant="tint">Our Mission</x-badge>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-[var(--eg-text)] leading-tight">
            Powering live experiences without the hidden fees
        </h1>
        <p class="text-base sm:text-lg text-[var(--eg-text-secondary)] max-w-2xl mx-auto leading-relaxed">
            EventGo is a modern event discovery and ticketing platform built for both web and mobile (iOS &amp; Android). Whether you're hosting a 50-person workshop or a 5,000-guest music festival, we give you everything you need to sell tickets, scan guests at the door, and grow your community.
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
            <x-button href="{{ route('events.index') }}" variant="primary" size="lg">Explore Events</x-button>
            <x-button href="{{ route('events.create') }}" variant="secondary" size="lg">Host an Event</x-button>
        </div>
    </div>
</section>

{{-- Key Highlights Strip --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['0%', 'Fee on Free Events', 'Host community meetups and free shows at zero cost.'],
            ['Instant', 'QR & PDF Tickets', 'Delivered immediately in-app and downloadable as PDF.'],
            ['Direct', 'PayPal Payouts', 'Connect your PayPal account for fast, secure payouts.'],
            ['iOS + Android', 'Mobile App Live', 'Discover events, follow organizers, and scan tickets on the go.'],
        ] as [$stat, $title, $desc])
            <x-card padding="p-5" class="space-y-1">
                <p class="text-2xl font-extrabold text-[var(--eg-primary)]">{{ $stat }}</p>
                <p class="text-sm font-bold text-[var(--eg-text)]">{{ $title }}</p>
                <p class="text-xs text-[var(--eg-text-secondary)] leading-relaxed">{{ $desc }}</p>
            </x-card>
        @endforeach
    </div>
</section>

{{-- Built for Attendees vs Organizers --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
        <h2 class="text-3xl font-extrabold tracking-tight text-[var(--eg-text)]">Everything you need in one platform</h2>
        <p class="text-sm sm:text-base text-[var(--eg-text-secondary)]">
            Designed from the ground up to deliver a seamless experience from discovery to check-in.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <x-card class="space-y-5">
            <x-badge variant="tint">For Attendees</x-badge>
            <h3 class="text-2xl font-bold text-[var(--eg-text)]">Discover &amp; attend effortlessly</h3>
            <ul class="space-y-3 text-sm text-[var(--eg-text-secondary)]">
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Smart Discovery:</strong> Filter events by city, category, date, and price to find what's happening near you.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Save &amp; Follow:</strong> Bookmark favorite events, follow organizers, and add events directly to your calendar.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Secure Checkout:</strong> Fast, protected payments powered by PayPal with transparent pricing upfront.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Instant QR Tickets:</strong> Access your scannable QR code in the EventGo app or download a printable PDF.</span></li>
            </ul>
        </x-card>

        <x-card class="space-y-5">
            <x-badge variant="accent">For Organizers</x-badge>
            <h3 class="text-2xl font-bold text-[var(--eg-text)]">Sell out faster &amp; keep more</h3>
            <ul class="space-y-3 text-sm text-[var(--eg-text-secondary)]">
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Multi-Tier Ticketing:</strong> Create General Admission, VIP, Early Bird, or Free tiers with capacity caps.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Built-In Door Scanner:</strong> Validate guest QR tickets in seconds right from your phone — no extra hardware needed.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Payment QR &amp; Promotions:</strong> Accept in-person QR payments and boost your event to featured spotlight slots.</span></li>
                <li class="flex items-start gap-2.5"><span class="text-[var(--eg-primary)] font-bold">&check;</span><span><strong>Hybrid &amp; Live Streams:</strong> Attach live-stream links for virtual or hybrid audiences worldwide.</span></li>
            </ul>
        </x-card>
    </div>
</section>

{{-- How It Works --}}
<section class="bg-[var(--eg-surface)] border-y border-[var(--eg-border)] py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <h2 class="text-3xl font-extrabold tracking-tight text-[var(--eg-text)]">How it works</h2>
            <p class="text-sm sm:text-base text-[var(--eg-text-secondary)]">Go from idea to sold-out event in three simple steps.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['01', 'Create or Discover', 'Publish your event page with photos, tiers, and venue details in minutes — or browse thousands of local experiences.'],
                ['02', 'Book & Pay Securely', 'Attendees check out securely via PayPal and receive instant QR & PDF tickets in their account.'],
                ['03', 'Scan & Enjoy', 'Use the EventGo mobile app to check in guests at the door smoothly and track your event in real time.'],
            ] as [$num, $stepTitle, $stepDesc])
                <x-card class="space-y-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[var(--eg-primary-tint)] text-[var(--eg-primary)] font-extrabold text-sm">{{ $num }}</span>
                    <h3 class="text-lg font-bold text-[var(--eg-text)]">{{ $stepTitle }}</h3>
                    <p class="text-sm text-[var(--eg-text-secondary)] leading-relaxed">{{ $stepDesc }}</p>
                </x-card>
            @endforeach
        </div>
    </div>
</section>

{{-- Bottom CTA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="rounded-3xl bg-gradient-to-r from-[#584CF4] to-[#4A3DD1] px-8 py-12 text-center space-y-4 shadow-[var(--eg-shadow-lg)]">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Ready to host your next event?</h2>
        <p class="text-sm sm:text-base text-white/85 max-w-xl mx-auto">
            Join organizers across the globe using EventGo to sell tickets and build unforgettable communities.
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('events.create') }}" class="px-6 py-3.5 rounded-2xl bg-white text-[#584CF4] font-bold text-sm shadow-md hover:bg-[#F8F9FA] transition">
                Create an Event
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-2xl bg-white/15 text-white font-bold text-sm border border-white/25 hover:bg-white/20 transition">
                Contact Our Team
            </a>
        </div>
    </div>
</section>
@endsection
