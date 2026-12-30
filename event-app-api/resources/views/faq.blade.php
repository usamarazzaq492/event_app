@extends('layouts.redesign')

@section('title', 'Help & FAQ — EventGo')
@section('meta_description', 'Find answers about buying tickets, QR check-in, refunds, hosting events, PayPal payouts, and account privacy.')

@section('content')
<section class="bg-[var(--eg-surface)] border-b border-[var(--eg-border)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center space-y-4">
        <x-badge variant="tint">Help Center</x-badge>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)]">Frequently Asked Questions</h1>
        <p class="text-sm sm:text-base text-[var(--eg-text-secondary)] max-w-xl mx-auto">
            Everything you need to know about attending events, hosting on EventGo, payments, and tickets.
        </p>
        <div class="max-w-md mx-auto pt-2">
            <input type="text" id="eg-faq-search" placeholder="Search questions (e.g. refund, PayPal, QR)..."
                   oninput="var q=this.value.toLowerCase();document.querySelectorAll('.eg-faq-item').forEach(function(el){el.style.display=el.textContent.toLowerCase().includes(q)?'':'none';});"
                   class="w-full px-4 py-3 text-sm bg-[var(--eg-bg)] text-[var(--eg-text)] placeholder:text-[var(--eg-text-muted)] rounded-2xl border border-[var(--eg-border)] focus:outline-none focus:ring-2 focus:ring-[var(--eg-primary)]">
        </div>
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    @foreach([
        'Attendees & Tickets' => [
            ['How do I receive my tickets after booking?', 'Immediately after checkout, your tickets appear in your EventGo account (both on the website under Profile → My Tickets and in the EventGo iOS & Android app). Each ticket includes a unique QR code and a downloadable PDF.'],
            ['Do I need to print my ticket?', 'No. Simply show the QR code on your phone in the EventGo app or open your downloaded PDF at the venue entrance. Printing is optional.'],
            ['Can I save events to check out later?', 'Yes! Click the heart icon on any event card or event page to save it to your account, and use the "Add to Calendar (.ics)" button to add it directly to Apple Calendar, Google Calendar, or Outlook.'],
            ['What if an event is rescheduled or canceled?', 'If an organizer reschedules an event, your existing QR ticket remains valid for the new date. If an event is canceled, you are eligible for a refund according to the event refund policy and PayPal buyer protections.'],
        ],
        'Payments & Refunds' => [
            ['What payment methods are supported?', 'All paid ticket orders are processed securely through PayPal, allowing you to pay with your PayPal balance, debit card, or credit card. EventGo never stores your raw card numbers.'],
            ['How do I request a refund?', 'Refund eligibility is set by each event organizer. To request a refund, contact the organizer or reach our Support team via the Contact page with your order email and event name.'],
            ['Are there hidden fees at checkout?', 'No. Free events are always 0% fee. For paid events, the ticket price and any applicable processing fee are shown clearly before you confirm payment.'],
        ],
        'Organizers & Payouts' => [
            ['How much does it cost to host an event?', 'Hosting free events is 100% free (0% platform fee). For paid events, a transparent platform commission applies only when you sell a ticket.'],
            ['How and when do I get paid?', 'Connect your PayPal account in your Profile settings via PayPal Connect. Ticket proceeds (minus platform commission) are routed directly to your connected PayPal account.'],
            ['How do I check in guests at the door?', 'Download the EventGo mobile app (iOS or Android), sign in with your organizer account, open your event, and use the built-in QR Ticket Scanner to validate guests in seconds.'],
            ['Can I create multiple ticket tiers like General and VIP?', 'Yes. You can configure General Admission, VIP, and custom ticket tiers with individual prices and capacity caps so your event never oversells.'],
            ['How do Event Promotions work?', 'Open any of your events and click "Promote Event" to purchase a Spotlight package. Promoted events appear at the top of the Homepage and Featured listings.'],
        ],
        'Account & Privacy' => [
            ['How do I reset my password?', 'Click "Sign In" → "Forgot Password" and enter your email. We will send a one-time verification code (OTP) so you can securely set a new password. Resetting your password also signs out all previous sessions.'],
            ['How do I permanently delete my account?', 'You can delete your account anytime from Profile → Account Settings on web or mobile, or follow the instructions on our Account Deletion page.'],
        ],
    ] as $sectionTitle => $items)
        <section class="space-y-3">
            <h2 class="text-xl font-extrabold tracking-tight text-[var(--eg-text)]">{{ $sectionTitle }}</h2>
            <div class="space-y-3">
                @foreach($items as [$q, $a])
                    <details class="eg-faq-item group bg-[var(--eg-surface)] rounded-2xl border border-[var(--eg-border)] shadow-[var(--eg-shadow-sm)] p-5">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm sm:text-base text-[var(--eg-text)] list-none">
                            <span>{{ $q }}</span>
                            <span class="text-[var(--eg-primary)] transition-transform group-open:rotate-45 text-xl leading-none shrink-0">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--eg-text-secondary)]">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endforeach

    <x-card class="text-center py-8 space-y-3">
        <h3 class="text-lg font-bold text-[var(--eg-text)]">Still have questions?</h3>
        <p class="text-sm text-[var(--eg-text-secondary)]">Our support team responds within 24 hours, 7 days a week.</p>
        <div class="pt-1">
            <x-button href="{{ route('contact') }}" variant="primary" size="sm">Contact Support</x-button>
        </div>
    </x-card>
</div>
@endsection
