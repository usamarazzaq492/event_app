@extends('layouts.redesign')

@section('title', 'Contact & Support — EventGo')
@section('meta_description', 'Get help with tickets, orders, event hosting, PayPal payouts, or partnerships. Contact the EventGo support team.')

@section('content')
{{-- Header --}}
<section class="bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center space-y-3">
        <x-badge variant="tint">Support Center</x-badge>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)]">How can we help you?</h1>
        <p class="text-sm sm:text-base text-[var(--eg-text-secondary)] max-w-2xl mx-auto">
            Whether you have a question about a ticket order, need help setting up your event, or want to report an issue, our team typically responds within 24 hours.
        </p>
    </div>
</section>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if(session('success'))
        <div class="mb-8 rounded-2xl bg-[var(--eg-success)] text-white px-5 py-4 text-sm font-medium shadow-[var(--eg-shadow-sm)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">
        {{-- Left Column: Support Topics & Info (2/5) --}}
        <div class="lg:col-span-2 space-y-4">
            <x-card padding="p-5" class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[var(--eg-primary)]">Attendee Support</p>
                <h3 class="text-base font-bold text-[var(--eg-text)]">Tickets, Orders &amp; Refunds</h3>
                <p class="text-xs text-[var(--eg-text-secondary)] leading-relaxed">
                    Need help finding your QR ticket, downloading a PDF receipt, or contacting an event organizer? Include your order email in the form.
                </p>
            </x-card>

            <x-card padding="p-5" class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[var(--eg-primary)]">Organizer Support</p>
                <h3 class="text-base font-bold text-[var(--eg-text)]">Events, Promotions &amp; Payouts</h3>
                <p class="text-xs text-[var(--eg-text-secondary)] leading-relaxed">
                    Questions about connecting PayPal, managing ticket tiers, using the mobile QR scanner, or boosting your event visibility? We're here to help.
                </p>
            </x-card>

            <x-card padding="p-5" class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[var(--eg-error)]">Trust &amp; Safety</p>
                <h3 class="text-base font-bold text-[var(--eg-text)]">Report an Event or Account</h3>
                <p class="text-xs text-[var(--eg-text-secondary)] leading-relaxed">
                    See a suspicious listing or policy violation? Report it directly inside the app or select "Trust &amp; Safety" in the form for priority review.
                </p>
            </x-card>

            <x-card padding="p-5" class="space-y-2.5">
                <h3 class="text-sm font-bold text-[var(--eg-text)]">Quick Self-Service Links</h3>
                <ul class="space-y-1.5 text-xs font-semibold text-[var(--eg-primary)]">
                    <li><a href="{{ route('faq') }}" class="hover:underline">Browse Help &amp; FAQ &rarr;</a></li>
                    <li><a href="{{ route('account-deletion') }}" class="hover:underline">Account &amp; Data Deletion &rarr;</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:underline">Terms of Service &rarr;</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:underline">Privacy Policy &rarr;</a></li>
                </ul>
            </x-card>
        </div>

        {{-- Right Column: Contact Form (3/5) --}}
        <div class="lg:col-span-3">
            <x-card class="space-y-5 shadow-[var(--eg-shadow-md)]">
                <div>
                    <h2 class="text-xl font-bold text-[var(--eg-text)]">Send us a message</h2>
                    <p class="text-xs text-[var(--eg-text-secondary)] mt-1">Average response time: under 24 hours (7 days a week).</p>
                </div>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-input label="Full Name" name="name" value="{{ old('name') }}" placeholder="Jane Doe" :error="$errors->first('name')" required />
                        <x-input label="Email Address" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" :error="$errors->first('email')" required />
                    </div>

                    <div class="space-y-1.5">
                        <label for="subject" class="block text-sm font-medium text-[var(--eg-text)]">Topic</label>
                        <select id="subject" name="subject"
                                class="w-full px-4 py-2.5 text-sm bg-[var(--eg-surface)] text-[var(--eg-text)] rounded-[var(--eg-radius-md)] border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)] cursor-pointer">
                            <option value="Ticket & Order Help" @selected(old('subject') === 'Ticket & Order Help')>Ticket &amp; Order Help</option>
                            <option value="Organizer & PayPal Payouts" @selected(old('subject') === 'Organizer & PayPal Payouts')>Organizer &amp; PayPal Payouts</option>
                            <option value="Event Promotions" @selected(old('subject') === 'Event Promotions')>Event Promotions</option>
                            <option value="Trust & Safety Report" @selected(old('subject') === 'Trust & Safety Report')>Trust &amp; Safety Report</option>
                            <option value="Partnerships & Press" @selected(old('subject') === 'Partnerships & Press')>Partnerships &amp; Press</option>
                            <option value="General Inquiry" @selected(old('subject') === 'General Inquiry')>General Inquiry</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="message" class="block text-sm font-medium text-[var(--eg-text)]">Message</label>
                        <textarea id="message" name="message" rows="6" required
                                  placeholder="Tell us how we can help. If this is about a booking, please include the event name and email used at checkout."
                                  class="w-full px-4 py-2.5 text-sm bg-[var(--eg-surface)] text-[var(--eg-text)] placeholder:text-[var(--eg-text-muted)] rounded-[var(--eg-radius-md)] border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-xs font-medium text-[var(--eg-error)]">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-button type="submit" variant="primary" size="lg" class="w-full">
                        Send Message
                    </x-button>
                </form>
            </x-card>
        </div>
    </div>
</div>
@endsection
