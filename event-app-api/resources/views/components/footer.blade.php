<footer class="bg-[#181A20] text-[#9CA3AF] mt-20 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
        <div class="grid grid-cols-2 md:grid-cols-6 gap-8 pb-12 border-b border-white/10">
            {{-- Brand & App Downloads --}}
            <div class="col-span-2 space-y-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('brand/logo-lockup-dark.svg') }}" alt="EventGo" class="h-8 w-auto">
                </a>
                <p class="text-sm leading-relaxed max-w-xs text-[#9CA3AF]">
                    Discover concerts, food festivals, sports, and unforgettable local experiences. Host events with 0% fee on free tickets.
                </p>
                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="https://apps.apple.com" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-semibold border border-white/10 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                        <span>App Store</span>
                    </a>
                    <a href="https://play.google.com" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-semibold border border-white/10 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 010 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
                        <span>Google Play</span>
                    </a>
                </div>
            </div>

            {{-- Discover --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Discover</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('events.index') }}" class="hover:text-white transition">Browse Events</a></li>
                    <li><a href="{{ route('ads.index') }}" class="hover:text-white transition">Featured</a></li>
                    <li><a href="{{ route('events.search', ['category' => 'Music']) }}" class="hover:text-white transition">Music</a></li>
                    <li><a href="{{ route('events.search', ['category' => 'Food']) }}" class="hover:text-white transition">Food &amp; Drink</a></li>
                    <li><a href="{{ route('events.search', ['category' => 'Sports']) }}" class="hover:text-white transition">Sports</a></li>
                </ul>
            </div>

            {{-- Organizers --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Plan Events</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('events.create') }}" class="hover:text-white transition">Create Event</a></li>
                    <li><a href="{{ route('promotion.select-event') }}" class="hover:text-white transition">Promote Events</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition">Pricing &amp; Fees</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">Organizer Tools</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Company</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition">Help &amp; FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            {{-- Legal --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Legal</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms of Service</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="{{ route('account-deletion') }}" class="hover:text-white transition">Account Deletion</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#6B7280]">
            <p>&copy; {{ date('Y') }} EventGo. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <span>Instant QR Tickets</span>
                <span>&bull;</span>
                <span>Secured by PayPal</span>
            </div>
        </div>
    </div>
</footer>
