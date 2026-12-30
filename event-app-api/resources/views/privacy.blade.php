@extends('layouts.redesign')

@section('title', 'Privacy Policy — EventGo')
@section('meta_description', 'Learn how EventGo collects, uses, protects, and lets you control your personal data under GDPR and CCPA standards.')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="space-y-2 border-b border-[var(--eg-border)] pb-6 mb-10">
        <x-badge variant="neutral">Legal</x-badge>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--eg-text)]">Privacy Policy</h1>
        <p class="text-xs text-[var(--eg-text-secondary)]">Effective Date: {{ date('F j, Y') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        {{-- Sticky Table of Contents --}}
        <aside class="hidden lg:block lg:sticky lg:top-24">
            <x-card padding="p-5" class="space-y-2.5 text-xs font-semibold text-[var(--eg-text-secondary)]">
                <p class="uppercase tracking-wider text-[11px] text-[var(--eg-text-muted)] mb-2">Contents</p>
                <a href="#priv-1" class="block hover:text-[var(--eg-primary)]">1. Data We Collect</a>
                <a href="#priv-2" class="block hover:text-[var(--eg-primary)]">2. How We Use Data</a>
                <a href="#priv-3" class="block hover:text-[var(--eg-primary)]">3. Sharing &amp; Processors</a>
                <a href="#priv-4" class="block hover:text-[var(--eg-primary)]">4. Cookies &amp; Storage</a>
                <a href="#priv-5" class="block hover:text-[var(--eg-primary)]">5. Security &amp; Retention</a>
                <a href="#priv-6" class="block hover:text-[var(--eg-primary)]">6. Your Rights (GDPR / CCPA)</a>
                <a href="#priv-7" class="block hover:text-[var(--eg-primary)]">7. Children's Privacy</a>
                <a href="#priv-8" class="block hover:text-[var(--eg-primary)]">8. Contact</a>
            </x-card>
        </aside>

        <div class="lg:col-span-3">
            <x-card class="space-y-7 text-sm leading-relaxed text-[var(--eg-text-secondary)]">
                <section id="priv-1" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">1. Information We Collect</h2>
                    <p>We collect information you provide directly (name, email address, phone number, profile photo, bio, and event listings), transaction metadata when you book tickets, and technical data (IP address, device type, and approximate location when you search for nearby events).</p>
                </section>

                <section id="priv-2" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">2. How We Use Your Information</h2>
                    <p>We use your data to create and secure your account, deliver QR and PDF tickets, process payments and organizer payouts via PayPal, send transactional emails (order confirmations, OTP codes, password resets), prevent fraud, and improve event recommendations.</p>
                </section>

                <section id="priv-3" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">3. Sharing &amp; Third-Party Processors</h2>
                    <p>We do <strong>not</strong> sell your personal information. When you book a ticket, your name and booking details are shared with that event's Organizer solely for check-in and event communications. Payment processing is handled securely by PayPal under their privacy and PCI-DSS standards.</p>
                </section>

                <section id="priv-4" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">4. Cookies &amp; Local Storage</h2>
                    <p>We use essential HTTP-only, secure cookies to keep you signed in and protect forms against CSRF attacks, plus local storage for display preferences such as light/dark mode.</p>
                </section>

                <section id="priv-5" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">5. Security &amp; Data Retention</h2>
                    <p>All traffic is encrypted in transit via HTTPS/TLS, passwords are hashed with bcrypt, and API tokens have strict expiration limits. We retain account data while your account is active and delete or anonymize it upon request, except where retention is required by financial or tax law.</p>
                </section>

                <section id="priv-6" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">6. Your Privacy Rights (GDPR &amp; CCPA)</h2>
                    <p>Depending on your location, you have the right to access, correct, export, or permanently delete your personal data. You can exercise these rights anytime in your Profile settings or via our <a href="{{ route('account-deletion') }}" class="text-[var(--eg-primary)] font-semibold hover:underline">Account Deletion page</a>.</p>
                </section>

                <section id="priv-7" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">7. Children's Privacy</h2>
                    <p>EventGo is not directed to children under 13, and we do not knowingly collect personal data from children under 13. If you believe a child has provided us data, please contact us for immediate removal.</p>
                </section>

                <section id="priv-8" class="space-y-2">
                    <h2 class="text-lg font-bold text-[var(--eg-text)]">8. Contact Us</h2>
                    <p>For privacy requests or questions, please reach our team through the <a href="{{ route('contact') }}" class="text-[var(--eg-primary)] font-semibold hover:underline">Contact page</a>.</p>
                </section>
            </x-card>
        </div>
    </div>
</div>
@endsection
