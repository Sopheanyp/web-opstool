<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OpsTools — Web, Server & Security Diagnostics')</title>
    <meta name="description" content="@yield('meta_description', 'Fast, free developer and sysadmin diagnostic tools: SSL Checker, DNS Lookup, HTTP Security Headers Analyzer, Password Generator, and Nginx/Cron Config Generator.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'OpsTools — Web, Server & Security Diagnostics')">
    <meta property="og:description" content="@yield('meta_description', 'Fast, free developer and sysadmin diagnostic tools for web, server, and security auditing.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name', 'OpsTools Diagnostics') }}">

    {{-- Early theme initialization to prevent flash of unstyled content --}}

    <!-- adsebse -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2374164363746958"
     crossorigin="anonymous"></script>

    <script>
        (function () {
            const stored = localStorage.getItem('opstools_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    {{-- Compiled Tailwind CSS (local, non-blocking, cache-busted) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 1 }}">

    {{-- Google Fonts: Inter & JetBrains Mono (non-render-blocking) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    </noscript>

    {{-- JSON-LD Structured Data --}}
    @hasSection('schema')
        @yield('schema')
    @else
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => config('app.name', 'OpsTools Diagnostics'),
            'url' => url('/'),
            'applicationCategory' => 'DeveloperApplication',
            'operatingSystem' => 'All',
            'description' => 'Free web, server, and security diagnostic toolkit for developers and system administrators.',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif

    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 antialiased selection:bg-indigo-500 selection:text-white">

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 dark:border-slate-800/80 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <svg class="w-8 h-8 text-indigo-500 transition-transform group-hover:scale-105" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="32" height="32" rx="8" fill="currentColor" fill-opacity="0.15"/>
                        <rect x="0.75" y="0.75" width="30.5" height="30.5" rx="7.25" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M9 12L14 16L9 20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 20H23" stroke="#10B981" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                    <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Ops<span class="text-indigo-600 dark:text-indigo-400">Tools</span>
                    </span>
                </a>

                {{-- Desktop Tool Links --}}
                <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['route' => 'tools.ssl', 'label' => 'SSL Checker'],
                            ['route' => 'tools.dns', 'label' => 'DNS Lookup'],
                            ['route' => 'tools.headers', 'label' => 'Security Headers'],
                            ['route' => 'tools.password', 'label' => 'Password Generator'],
                            ['route' => 'tools.server-config', 'label' => 'Nginx / Cron'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['route']) ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800/70' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('guides.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('guides.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800/70' }}">
                        Guides
                    </a>
                </nav>

                {{-- Right Controls: Theme Toggle & Mobile Menu Button --}}
                <div class="flex items-center gap-2">
                    <button id="theme-toggle"
                            type="button"
                            aria-label="Toggle dark mode"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        {{-- Sun icon (shown in dark mode) --}}
                        <svg id="theme-icon-sun" class="hidden dark:block h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        {{-- Moon icon (shown in light mode) --}}
                        <svg id="theme-icon-moon" class="block dark:hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </button>

                    <button id="mobile-menu-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-controls="mobile-nav"
                            aria-label="Open navigation menu"
                            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <nav id="mobile-nav" aria-label="Mobile Navigation" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-4 py-3 space-y-1">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs($item['route']) ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/70' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('guides.index') }}"
               class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('guides.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800/70' }}">
                Guides
            </a>
        </nav>
    </header>

    {{-- AdSense Top Banner (CLS-safe fixed min-height, separated from interactive controls) --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- AdSense Top Banner -->
        <x-ad-slot type="top_banner" />
    </div>

    {{-- Main Page Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    {{-- AdSense Sidebar/Bottom Slot (Generous margin from tool action buttons) --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- AdSense Sidebar/Bottom -->
        <x-ad-slot type="bottom_banner" />
    </div>

    {{-- Footer with Mandatory AdSense Compliance Links --}}
    <footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-sm text-slate-500 dark:text-slate-400">
                    &copy; {{ date('Y') }} <span class="font-semibold text-slate-700 dark:text-slate-200">OpsTools Diagnostics</span>. Built for developers &amp; sysadmins.
                </div>

                <nav aria-label="Footer Compliance Links" class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                    <a href="{{ route('guides.index') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Guides</a>
                    <a href="{{ route('pages.about') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">About Us</a>
                    <a href="{{ route('pages.contact') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Contact Us</a>
                    <a href="{{ route('pages.privacy') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Privacy Policy</a>
                    <a href="{{ route('pages.terms') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Terms of Service</a>
                </nav>
            </div>
            <p class="mt-4 text-center md:text-left text-xs text-slate-400 dark:text-slate-500">
                Affiliate Disclosure: OpsTools participates in affiliate marketing programs and may earn a commission from qualifying purchases at no additional cost to you.
            </p>
        </div>
    </footer>

    {{-- Vanilla JS: Theme Toggle & Mobile Menu --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggle = document.getElementById('theme-toggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    const isDark = document.documentElement.classList.toggle('dark');
                    localStorage.setItem('opstools_theme', isDark ? 'dark' : 'light');
                });
            }

            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileNav = document.getElementById('mobile-nav');
            if (mobileToggle && mobileNav) {
                mobileToggle.addEventListener('click', function () {
                    const expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
                    mobileToggle.setAttribute('aria-expanded', String(!expanded));
                    mobileNav.classList.toggle('hidden');
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
