@extends('layouts.redesign')

@section('title', 'Terms of Service — EventGo')
@section('meta_description', 'Read the Terms of Service governing your use of the EventGo website, mobile apps, ticket purchases, and event hosting.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="space-y-2 border-b border-[var(--eg-border)] pb-6 mb-10">
        <x-badge variant="neutral">Legal</x-badge>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)]">Terms of Service</h1>
        <p class="text-xs text-[var(--eg-text-secondary)]">Effective Date: {{ date('F j, Y') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        {{-- Sticky Table of Contents --}}
        <aside class="hidden lg:block lg:sticky lg:top-24">
            <x-card padding="p-5" class="space-y-2.5 text-xs font-semibold text-[var(--eg-text-secondary)]">
                <p class="uppercase tracking-wider text-[11px] text-[var(--eg-text-muted)] mb-2">Contents</p>
                <a href="#tos-1" class="block hover:text-[var(--eg-primary)]">1. Acceptance &amp; Eligibility</a>
                <a href="#tos-2" class="block hover:text-[var(--eg-primary)]">2. Accounts &amp; Security</a>
                <a href="#tos-3" class="block hover:text-[var(--eg-primary)]">3. Marketplace Role</a>
                <a href="#tos-4" class="block hover:text-[var(--eg-primary)]">4. Tickets, Pricing &amp; Fees</a>
                <a href="#tos-5" class="block hover:text-[var(--eg-primary)]">5. Refunds &amp; Cancellations</a>
                <a href="#tos-6" class="block hover:text-[var(--eg-primary)]">6. Organizer Obligations</a>
                <a href="#tos-7" class="block hover:text-[var(--eg-primary)]">7. Prohibited Conduct</a>
                <a href="#tos-8" class="block hover:text-[var(--eg-primary)]">8. Intellectual Property</a>
                <a href="#tos-9" class="block hover:text-[var(--eg-primary)]">9. Liability &amp; Disclaimers</a>
                <a href="#tos-10" class="block hover:text-[var(--eg-primary)]">10. Contact</a>
            </x-card>
        </aside>

        {{-- Content --}}
        <div class="lg:col-span-3">
            <x-card class="space-y-7 text-sm leading-relaxed text-[var(--eg-text-secondary)]">
                <section id="tos-1" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">1. Acceptance &amp; Eligibility</h2>
                    <p>By accessing or using the EventGo website (eventgo-live.com) or the EventGo iOS and Android mobile applications, you agree to be bound by these Terms of Service. You must be at least 13 years old (or the age of digital consent in your jurisdiction) to use EventGo, and at least 18 years old to host paid events or receive payouts.</p>
                </section>

                <section id="tos-2" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">2. Accounts &amp; Security</h2>
                    <p>You are responsible for maintaining the confidentiality of your login credentials and for all activity under your account. You agree to provide accurate registration information and notify us immediately of any unauthorized access.</p>
                </section>

                <section id="tos-3" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">3. Marketplace Role</h2>
                    <p>EventGo operates as a ticketing and event discovery platform connecting independent event organizers ("Organizers") with attendees ("Attendees"). EventGo is not the creator, owner, or host of listed events unless explicitly stated. Organizers are solely responsible for event delivery, safety, venue compliance, and accuracy of event listings.</p>
                </section>

                <section id="tos-4" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">4. Tickets, Pricing &amp; Fees</h2>
                    <p>Free events carry a 0% platform fee. For paid events, ticket prices are set by the Organizer, and all applicable platform or payment processing fees are displayed prior to purchase. Payments are processed securely through PayPal. Upon successful payment, EventGo issues a digital QR ticket and PDF receipt.</p>
                </section>

                <section id="tos-5" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">5. Refunds &amp; Cancellations</h2>
                    <p>Refund policies are determined by each Organizer and apply to all purchases for their event. If an event is canceled by the Organizer, Attendees are entitled to a refund of the ticket price. Platform and payment processing fees may be non-refundable unless required by law.</p>
                </section>

                <section id="tos-6" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">6. Organizer Obligations &amp; Payouts</h2>
                    <p>Organizers must connect a valid PayPal account to receive payouts for paid events and are solely responsible for collecting, reporting, and remitting any applicable sales, VAT, or local taxes. EventGo reserves the right to hold or reverse payouts in the event of fraud, chargebacks, or canceled events.</p>
                </section>

                <section id="tos-7" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">7. Prohibited Conduct &amp; Anti-Scalping</h2>
                    <p>You may not post fraudulent, illegal, or misleading events; use automated bots to purchase or scrape tickets; counterfeit QR codes; harass other users; or circumvent platform fees. We may remove listings or suspend accounts that violate these rules without prior notice.</p>
                </section>

                <section id="tos-8" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">8. Intellectual Property</h2>
                    <p>The EventGo name, logo, software, and design are protected by intellectual property laws. By uploading event images or descriptions, Organizers grant EventGo a non-exclusive license to display and promote that content across our website, apps, and marketing channels.</p>
                </section>

                <section id="tos-9" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">9. Limitation of Liability</h2>
                    <p>EventGo is provided "as is" without warranties of any kind. To the maximum extent permitted by law, EventGo shall not be liable for indirect, incidental, or consequential damages arising from attendance at any third-party event or interruptions in service.</p>
                </section>

                <section id="tos-10" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">10. Changes &amp; Contact</h2>
                    <p>We may update these Terms from time to time. Continued use after updates constitutes acceptance. For questions, please reach us through the <a href="{{ route('contact') }}" class="text-[var(--eg-primary)] font-semibold hover:underline">Contact page</a>.</p>
                </section>
            </x-card>
        </div>
    </div>
</div>
@endsection
