<footer class="bg-[#181A20] text-[#9CA3AF] mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-white/10">
            <div class="space-y-3">
                <img src="{{ asset('brand/logo-lockup-dark.svg') }}" alt="EventGo" class="h-8 w-auto">
                <p class="text-sm leading-relaxed">
                    Discover concerts, food festivals, sports, and local experiences near you.
                </p>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white mb-3">Explore</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('events.index') }}" class="hover:text-white transition">Browse Events</a></li>
                    <li><a href="{{ route('ads.index') }}" class="hover:text-white transition">Featured &amp; Ads</a></li>
                    <li><a href="{{ route('events.create') }}" class="hover:text-white transition">Create an Event</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white mb-3">Company</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About EventGo</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition">Help &amp; FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white mb-3">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms of Service</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="{{ route('account-deletion') }}" class="hover:text-white transition">Account Deletion</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p>&copy; {{ date('Y') }} EventGo. All rights reserved.</p>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 rounded-lg bg-white/10 text-white font-medium">App Store</span>
                <span class="px-3 py-1.5 rounded-lg bg-white/10 text-white font-medium">Google Play</span>
            </div>
        </div>
    </div>
</footer>
