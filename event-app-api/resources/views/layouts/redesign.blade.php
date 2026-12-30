<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EventGo — Discover Events You\'ll Love')</title>
    <meta name="description" content="@yield('meta_description', 'Discover concerts, food festivals, sports, and local experiences near you on EventGo.')">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'EventGo — Discover Events You\'ll Love')">
    <meta property="og:description" content="@yield('meta_description', 'Discover concerts, food festivals, sports, and local experiences near you on EventGo.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/logo-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            var saved = localStorage.getItem('eg-theme');
            var theme = saved || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            window.egToggleTheme = function () {
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('eg-theme', next);
            };
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-[var(--eg-bg)] text-[var(--eg-text)] antialiased">
    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />
    <script>
        window.egToggleSave = async function (eventId, btn) {
            try {
                var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                var res = await fetch('/events/' + eventId + '/save', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                if (res.status === 401) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }
                if (!res.ok) return;
                var data = await res.json();
                var svg = btn.querySelector('svg');
                btn.setAttribute('aria-pressed', data.saved ? 'true' : 'false');
                if (data.saved) {
                    btn.classList.add('text-[#DC2626]');
                    btn.classList.remove('text-[#111827]');
                    if (svg) svg.setAttribute('fill', 'currentColor');
                } else {
                    btn.classList.remove('text-[#DC2626]');
                    btn.classList.add('text-[#111827]');
                    if (svg) svg.setAttribute('fill', 'none');
                }
            } catch (e) {}
        };
    </script>
    @stack('scripts')
</body>
</html>
