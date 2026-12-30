<header class="sticky top-0 z-40 bg-[var(--eg-surface)]/95 backdrop-blur-md border-b border-[var(--eg-border)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex items-center shrink-0">
            <img src="{{ asset('brand/logo-lockup-light.svg') }}" alt="EventGo" class="h-8 w-auto block [html[data-theme=dark]_&]:hidden">
            <img src="{{ asset('brand/logo-lockup-dark.svg') }}" alt="EventGo" class="h-8 w-auto hidden [html[data-theme=dark]_&]:block">
        </a>

        {{-- Primary Navigation (Desktop) --}}
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-[var(--eg-text-secondary)]">
            <a href="{{ route('events.index') }}" class="hover:text-[var(--eg-primary)] transition-colors">Browse Events</a>
            <a href="{{ route('events.create') }}" class="hover:text-[var(--eg-primary)] transition-colors">Create Event</a>
            <a href="{{ route('ads.index') }}" class="hover:text-[var(--eg-primary)] transition-colors">Promotions</a>
            <a href="{{ route('faq') }}" class="hover:text-[var(--eg-primary)] transition-colors">Help</a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2">
            <button
                type="button"
                onclick="window.egToggleTheme && window.egToggleTheme()"
                aria-label="Toggle theme"
                class="p-2 rounded-[var(--eg-radius-sm)] text-[var(--eg-text-secondary)] hover:bg-[var(--eg-bg)] hover:text-[var(--eg-text)] transition cursor-pointer"
                title="Toggle light/dark mode"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.07 6.07-.7-.7M6.34 6.34l-.7-.7m12.02 0-.7.7M6.34 17.66l-.7.7M12 7a5 5 0 100 10 5 5 0 000-10z"/>
                </svg>
            </button>

            <div class="hidden sm:flex items-center gap-2">
                @auth
                    <x-button href="{{ route('profile') }}" variant="secondary" size="sm">My Account</x-button>
                @else
                    <x-button href="{{ route('login') }}" variant="ghost" size="sm">Sign In</x-button>
                    <x-button href="{{ route('register') }}" variant="primary" size="sm">Sign Up</x-button>
                @endauth
            </div>

            {{-- Mobile Hamburger Button --}}
            <button
                type="button"
                aria-label="Open menu"
                aria-expanded="false"
                onclick="var m=document.getElementById('eg-mobile-menu');m.classList.toggle('hidden');this.setAttribute('aria-expanded',!m.classList.contains('hidden'))"
                class="md:hidden p-2 rounded-[var(--eg-radius-sm)] text-[var(--eg-text)] hover:bg-[var(--eg-bg)] transition cursor-pointer"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="eg-mobile-menu" class="hidden md:hidden border-t border-[var(--eg-border)] bg-[var(--eg-surface)] px-4 pt-3 pb-5 space-y-2 shadow-[var(--eg-shadow-md)]">
        <a href="{{ route('events.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-[var(--eg-text)] hover:bg-[var(--eg-bg)]">Browse Events</a>
        <a href="{{ route('events.create') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-[var(--eg-text)] hover:bg-[var(--eg-bg)]">Create Event</a>
        <a href="{{ route('ads.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-[var(--eg-text)] hover:bg-[var(--eg-bg)]">Promotions</a>
        <a href="{{ route('faq') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-[var(--eg-text)] hover:bg-[var(--eg-bg)]">Help &amp; FAQ</a>
        <div class="pt-3 mt-2 border-t border-[var(--eg-border)] flex flex-col gap-2">
            @auth
                <x-button href="{{ route('profile') }}" variant="primary" class="w-full">My Account</x-button>
            @else
                <x-button href="{{ route('login') }}" variant="secondary" class="w-full">Sign In</x-button>
                <x-button href="{{ route('register') }}" variant="primary" class="w-full">Sign Up</x-button>
            @endauth
        </div>
    </div>
</header>
