@props([
    'title' => 'Untitled Event',
    'date' => 'SAT, OCT 18',
    'venue' => 'Venue',
    'time' => '7:00 PM',
    'price' => 'Free',
    'image' => null,
    'href' => '#',
    'category' => null,
    'featured' => false,
    'rating' => null,
    'spotsLeft' => null,
    'eventId' => null,
    'saved' => false,
])

<article class="group relative flex flex-col bg-[var(--eg-surface)] rounded-2xl overflow-hidden shadow-[var(--eg-shadow-sm)] ring-1 ring-black/5 [html[data-theme=dark]_&]:ring-white/10 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[var(--eg-shadow-lg)]">
    <a href="{{ $href }}" class="block relative aspect-[16/10] bg-[var(--eg-bg)] overflow-hidden">
        @if($image)
            <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#584CF4]/20 via-[#7C72FF]/10 to-[#FFB800]/20">
                <img src="{{ asset('brand/logo-mark.svg') }}" alt="EventGo" class="h-10 opacity-40">
            </div>
        @endif

        {{-- Subtle bottom gradient for badge legibility --}}
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/55 via-black/15 to-transparent"></div>

        {{-- Date pill --}}
        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold tracking-wider uppercase rounded-xl bg-white/95 text-[#111827] shadow-sm backdrop-blur-md">
            <span class="w-1.5 h-1.5 rounded-full bg-[#584CF4]"></span>
            {{ $date }}
        </span>

        {{-- Featured / low-stock badge --}}
        @if($featured)
            <span class="absolute bottom-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#FFB800] text-[#111827] shadow-sm">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
                Featured
            </span>
        @elseif($spotsLeft)
            <span class="absolute bottom-3 left-3 px-2.5 py-1 text-[11px] font-bold rounded-full bg-[#DC2626] text-white shadow-sm">
                {{ $spotsLeft }}
            </span>
        @endif
    </a>

    {{-- Save / Favorite button --}}
    <button
        type="button"
        aria-label="{{ $saved ? 'Remove saved event' : 'Save event' }}"
        aria-pressed="{{ $saved ? 'true' : 'false' }}"
        @if($eventId) onclick="window.egToggleSave && window.egToggleSave({{ (int) $eventId }}, this)" @endif
        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 hover:bg-white {{ $saved ? 'text-[#DC2626]' : 'text-[#111827] hover:text-[#DC2626]' }} flex items-center justify-center shadow-sm backdrop-blur-md transition-all duration-200 hover:scale-110 cursor-pointer"
    >
        <svg class="w-4 h-4" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
        </svg>
    </button>

    {{-- Card Body --}}
    <a href="{{ $href }}" class="flex-1 flex flex-col p-5">
        <div class="flex items-center justify-between gap-2 mb-2">
            @if($category)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[var(--eg-primary-tint)] text-[var(--eg-primary)]">
                    {{ $category }}
                </span>
            @endif
            @if($rating)
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--eg-text)]">
                    <svg class="w-3.5 h-3.5 text-[#FFB800]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.368-2.448a1 1 0 00-1.175 0l-3.368 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
                    {{ $rating }}
                </span>
            @endif
        </div>

        <h3 class="text-[17px] font-bold leading-snug text-[var(--eg-text)] line-clamp-2 group-hover:text-[var(--eg-primary)] transition-colors">
            {{ $title }}
        </h3>

        <div class="mt-3 space-y-1.5 text-xs text-[var(--eg-text-secondary)]">
            <div class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0 text-[var(--eg-text-muted)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
                <span class="truncate">{{ $venue }}</span>
            </div>
            <div class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0 text-[var(--eg-text-muted)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $time }}</span>
            </div>
        </div>

        <div class="mt-4 pt-3.5 border-t border-[var(--eg-border)]/70 flex items-center justify-between">
            <span class="text-sm font-extrabold text-[var(--eg-primary)]">{{ $price }}</span>
            <span class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--eg-text-secondary)] group-hover:text-[var(--eg-primary)] transition-colors">
                Get Tickets
                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </span>
        </div>
    </a>
</article>
