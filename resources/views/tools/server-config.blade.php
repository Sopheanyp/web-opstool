@extends('layouts.app')

@section('title', $title)
@section('meta_description', $metaDescription)

@section('schema')
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @if(!empty($faqSchema))
        <script type="application/ld+json">
            {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
@endsection

@section('content')
    {{-- Page Header --}}
    <section class="mb-8">
        <div class="flex flex-wrap items-center gap-2.5 mb-3">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 dark:border-indigo-900/70 bg-indigo-50 dark:bg-indigo-950/50 px-3 py-1 text-xs font-mono font-medium text-indigo-700 dark:text-indigo-300">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                DevOps &amp; Sysadmin Configs
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                100% Client-Side
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            Nginx Server Block &amp; <span class="text-indigo-600 dark:text-indigo-400">Cron Job Generator</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Build production-ready Laravel &amp; PHP Nginx virtual host configurations or craft human-readable Linux Crontab schedules in seconds.
        </p>
    </section>

    {{-- Tab Switcher --}}
    <div class="mb-6 border-b border-slate-200 dark:border-slate-800">
        <div role="tablist" aria-label="Server Config Generators" class="flex flex-wrap gap-2 -mb-px">
            <button id="tab-btn-nginx"
                    type="button"
                    role="tab"
                    aria-selected="true"
                    aria-controls="panel-nginx"
                    class="inline-flex items-center gap-2 border-b-2 border-indigo-600 px-4 py-3 text-sm font-semibold text-indigo-600 dark:text-indigo-400 dark:border-indigo-400 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z" />
                </svg>
                <span>Nginx Server Block</span>
            </button>

            <button id="tab-btn-cron"
                    type="button"
                    role="tab"
                    aria-selected="false"
                    aria-controls="panel-cron"
                    class="inline-flex items-center gap-2 border-b-2 border-transparent px-4 py-3 text-sm font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Cron Job Expression</span>
            </button>
        </div>
    </div>

    {{-- Tab 1: Nginx Server Block Generator --}}
    <section id="panel-nginx" role="tabpanel" aria-labelledby="tab-btn-nginx" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Controls --}}
        <div class="lg:col-span-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Server Parameters</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Laravel &amp; PHP-FPM optimized virtual host</p>
            </div>

            <div>
                <label for="nginx-domain" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Domain Name</label>
                <input id="nginx-domain" type="text" value="example.com" placeholder="example.com"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3.5 py-2 font-mono text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div>
                <label for="nginx-root" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Web Root Path</label>
                <input id="nginx-root" type="text" value="/var/www/html/public" placeholder="/var/www/html/public"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3.5 py-2 font-mono text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="nginx-php" class="block text-sm font-medium text-slate-700 dark:text-slate-200">PHP-FPM Socket</label>
                    <select id="nginx-php"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="8.2">PHP 8.2</option>
                        <option value="8.3" selected>PHP 8.3</option>
                        <option value="8.4">PHP 8.4</option>
                    </select>
                </div>

                <div>
                    <label for="nginx-upload" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Max Upload Size</label>
                    <select id="nginx-upload"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="20M" selected>20M</option>
                        <option value="50M">50M</option>
                        <option value="100M">100M</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2.5 pt-1">
                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-2.5 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Force HTTP &rarr; HTTPS Redirect</span>
                    <input id="nginx-https" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-2.5 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Enable Gzip Compression</span>
                    <input id="nginx-gzip" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-2.5 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Add Essential Security Headers</span>
                    <input id="nginx-headers" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-2.5 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Static Asset Browser Caching</span>
                    <input id="nginx-cache" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>
            </div>
        </div>

        {{-- Live Nginx Config Output --}}
        <div class="lg:col-span-7 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-950 text-slate-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-800 px-5 py-3.5 bg-slate-900/90">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    <span id="nginx-filename" class="ml-2 font-mono text-xs text-slate-400">/etc/nginx/sites-available/example.com.conf</span>
                </div>

                <div class="flex items-center gap-2">
                    <span id="nginx-copy-toast" class="hidden rounded bg-emerald-950/80 border border-emerald-700/70 px-2 py-0.5 text-xs font-medium text-emerald-300">
                        Copied!
                    </span>
                    <button id="btn-copy-nginx"
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500 transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                        </svg>
                        <span>Copy Nginx Config</span>
                    </button>
                </div>
            </div>

            <pre class="p-5 overflow-x-auto text-xs sm:text-[13px] leading-relaxed font-mono text-slate-200"><code id="nginx-output"></code></pre>
        </div>
    </section>

    {{-- Tab 2: Cron Job Expression Generator --}}
    <section id="panel-cron" role="tabpanel" aria-labelledby="tab-btn-cron" class="hidden space-y-6">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm space-y-6">
            {{-- Quick Presets --}}
            <div>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Presets</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" data-cron="* * * * *" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Every Minute</button>
                    <button type="button" data-cron="*/5 * * * *" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Every 5 Minutes</button>
                    <button type="button" data-cron="0 * * * *" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Hourly</button>
                    <button type="button" data-cron="0 0 * * *" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Daily at Midnight</button>
                    <button type="button" data-cron="0 0 * * 0" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Weekly (Sunday)</button>
                    <button type="button" data-cron="0 0 1 * *" class="cron-preset rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Monthly (1st)</button>
                </div>
            </div>

            {{-- 5 Cron Fields --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div>
                    <label for="cron-min" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Minute</label>
                    <input id="cron-min" type="text" value="*" class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-center text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <select data-target="cron-min" class="cron-helper mt-1.5 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-600 dark:text-slate-400">
                        <option value="*">Every (*)</option>
                        <option value="0">At :00 (0)</option>
                        <option value="*/5">Every 5m (*/5)</option>
                        <option value="*/15">Every 15m (*/15)</option>
                        <option value="30">At :30 (30)</option>
                    </select>
                </div>

                <div>
                    <label for="cron-hour" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Hour</label>
                    <input id="cron-hour" type="text" value="*" class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-center text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <select data-target="cron-hour" class="cron-helper mt-1.5 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-600 dark:text-slate-400">
                        <option value="*">Every (*)</option>
                        <option value="0">00:00 (0)</option>
                        <option value="*/2">Every 2h (*/2)</option>
                        <option value="*/6">Every 6h (*/6)</option>
                        <option value="12">12:00 (12)</option>
                    </select>
                </div>

                <div>
                    <label for="cron-dom" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Day (Month)</label>
                    <input id="cron-dom" type="text" value="*" class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-center text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <select data-target="cron-dom" class="cron-helper mt-1.5 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-600 dark:text-slate-400">
                        <option value="*">Every (*)</option>
                        <option value="1">1st (1)</option>
                        <option value="15">15th (15)</option>
                        <option value="*/2">Every 2d (*/2)</option>
                    </select>
                </div>

                <div>
                    <label for="cron-month" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Month</label>
                    <input id="cron-month" type="text" value="*" class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-center text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <select data-target="cron-month" class="cron-helper mt-1.5 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-600 dark:text-slate-400">
                        <option value="*">Every (*)</option>
                        <option value="1">Jan (1)</option>
                        <option value="6">Jun (6)</option>
                        <option value="*/3">Quarterly (*/3)</option>
                    </select>
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label for="cron-dow" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Day (Week)</label>
                    <input id="cron-dow" type="text" value="*" class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3 py-2 font-mono text-sm text-center text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <select data-target="cron-dow" class="cron-helper mt-1.5 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2 py-1 text-xs text-slate-600 dark:text-slate-400">
                        <option value="*">Every (*)</option>
                        <option value="0">Sunday (0)</option>
                        <option value="1">Monday (1)</option>
                        <option value="1-5">Mon–Fri (1-5)</option>
                        <option value="6,0">Weekends (6,0)</option>
                    </select>
                </div>
            </div>

            {{-- Command Input --}}
            <div>
                <label for="cron-command" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Command to Execute</label>
                <input id="cron-command" type="text" value="php /var/www/html/artisan schedule:run >> /dev/null 2>&1"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3.5 py-2.5 font-mono text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            {{-- Cron Output & Human Translation --}}
            <div class="rounded-xl border border-slate-800 bg-slate-950 p-5 text-slate-100 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-wider text-slate-400">Human-Readable Schedule</span>
                        <p id="cron-human" class="mt-0.5 text-base font-semibold text-emerald-400">Runs every minute</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span id="cron-copy-toast" class="hidden rounded bg-emerald-950/80 border border-emerald-700/70 px-2 py-0.5 text-xs font-medium text-emerald-300">
                            Copied!
                        </span>
                        <button id="btn-copy-cron"
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition-colors">
                            <span>Copy Cron Line</span>
                        </button>
                    </div>
                </div>

                <div class="rounded-lg bg-slate-900 border border-slate-800 px-4 py-3 overflow-x-auto">
                    <code id="cron-output" class="font-mono text-sm text-indigo-300 whitespace-nowrap"></code>
                </div>
            </div>
        </div>
    </section>

    {{-- Monetization: Affiliate CTA --}}
    @if(config('app.show_affiliates') && filled(config('services.affiliates.nginx_cron')) && config('services.affiliates.nginx_cron') !== '#')
        <div class="mt-8">
            <x-affiliate-cta tool="server_config" />
        </div>
    @endif

    {{-- Internal Links to SSL Checker & DNS Lookup --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('tools.ssl') }}"
           class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex items-center justify-between gap-4 hover:border-indigo-500/60 transition-colors">
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    Verify Your TLS / SSL Certificate
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                    After enabling HTTPS in Nginx, inspect your certificate chain and expiry with our SSL Checker.
                </p>
            </div>
            <span class="text-indigo-600 dark:text-indigo-400 font-semibold group-hover:translate-x-1 transition-transform">&rarr;</span>
        </a>

        <a href="{{ route('tools.dns') }}"
           class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex items-center justify-between gap-4 hover:border-indigo-500/60 transition-colors">
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    Check Domain DNS Propagation
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                    Confirm your A, AAAA, and CNAME records point to your server IP using the DNS Lookup Tool.
                </p>
            </div>
            <span class="text-indigo-600 dark:text-indigo-400 font-semibold group-hover:translate-x-1 transition-transform">&rarr;</span>
        </a>
    </div>

    {{-- In-Content Ad Slot --}}
    <x-ad-slot type="in_content" />

    {{-- SEO Content Section (AdSense Compliance: 400+ words) --}}
    <article class="mt-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 sm:p-8 space-y-8 text-slate-600 dark:text-slate-300 leading-relaxed">
        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Best Practices for Production Nginx Configuration</h2>
            <p>
                Nginx is the standard reverse proxy and web server for modern PHP and Laravel applications thanks to its event-driven architecture and low memory footprint. A well-tuned <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">server</code> block does more than forward requests to PHP-FPM: it enforces HTTPS redirection, restricts access to hidden dotfiles such as <code class="font-mono text-sm">.env</code> and <code class="font-mono text-sm">.git</code>, and offloads static asset delivery from PHP.
            </p>
            <p>
                Always point the <code class="font-mono text-sm">root</code> directive directly to your framework's <code class="font-mono text-sm">public/</code> directory—never the project root—so configuration files and source code remain unreachable over HTTP. Enabling <strong>Gzip compression</strong> reduces HTML, CSS, and JSON payloads by 60–80%, while setting long <code class="font-mono text-sm">expires</code> headers on versioned static assets minimizes repeat round-trips. Finally, adding <code class="font-mono text-sm">X-Frame-Options</code>, <code class="font-mono text-sm">X-Content-Type-Options: nosniff</code>, and <code class="font-mono text-sm">Referrer-Policy</code> provides baseline defense-in-depth against clickjacking and MIME-sniffing attacks.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Understanding Linux Crontab Syntax</h2>
            <p>
                The Linux <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">cron</code> daemon executes scheduled background tasks using a five-field time specification followed by the shell command: <code class="font-mono text-sm">[minute] [hour] [day-of-month] [month] [day-of-week] [command]</code>. An asterisk (<code class="font-mono text-sm">*</code>) matches every possible value for that field, a slash (<code class="font-mono text-sm">*/5</code>) defines step intervals, and commas or hyphens specify lists and ranges.
            </p>
            <p>
                For Laravel applications, you only need a single cron entry running every minute (<code class="font-mono text-sm">* * * * *</code>) that invokes <code class="font-mono text-sm">php artisan schedule:run</code>. Laravel's internal scheduler then evaluates all registered jobs and runs only the tasks due at that exact minute, keeping your server crontab clean and version-controlled.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>

            <div class="space-y-3">
                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>How do I test an Nginx configuration before reloading?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        Always run <code class="font-mono text-xs">sudo nginx -t</code> after saving your server block. It validates syntax and file paths without interrupting live traffic. If it reports <code class="font-mono text-xs">syntax is ok</code>, apply changes gracefully with <code class="font-mono text-xs">sudo systemctl reload nginx</code>.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Why does the Cron line end with &gt;&gt; /dev/null 2&gt;&amp;1?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        By default, cron emails any stdout or stderr output to the local user's mailbox. Redirecting both standard output (<code class="font-mono text-xs">&gt;&gt; /dev/null</code>) and standard error (<code class="font-mono text-xs">2&gt;&amp;1</code>) prevents local mail spools from filling up disk space on production servers.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Should I update PHP's upload_max_filesize in addition to Nginx?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        Yes. Setting <code class="font-mono text-xs">client_max_body_size</code> in Nginx allows the request body through the proxy, but PHP-FPM also enforces <code class="font-mono text-xs">upload_max_filesize</code> and <code class="font-mono text-xs">post_max_size</code> in <code class="font-mono text-xs">php.ini</code>. Match all three values to avoid <code class="font-mono text-xs">413</code> or upload truncation errors.
                    </p>
                </details>
            </div>
        </section>
    </article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Tab Switcher ---
    const tabNginx = document.getElementById('tab-btn-nginx');
    const tabCron = document.getElementById('tab-btn-cron');
    const panelNginx = document.getElementById('panel-nginx');
    const panelCron = document.getElementById('panel-cron');

    const activeTabClasses = ['border-indigo-600', 'text-indigo-600', 'dark:text-indigo-400', 'dark:border-indigo-400'];
    const inactiveTabClasses = ['border-transparent', 'text-slate-500', 'hover:text-slate-700', 'dark:text-slate-400', 'dark:hover:text-slate-200'];

    function switchTab(target) {
        const isNginx = target === 'nginx';
        panelNginx.classList.toggle('hidden', !isNginx);
        panelCron.classList.toggle('hidden', isNginx);

        tabNginx.setAttribute('aria-selected', String(isNginx));
        tabCron.setAttribute('aria-selected', String(!isNginx));

        if (isNginx) {
            tabNginx.classList.add(...activeTabClasses);
            tabNginx.classList.remove(...inactiveTabClasses);
            tabCron.classList.remove(...activeTabClasses);
            tabCron.classList.add(...inactiveTabClasses);
        } else {
            tabCron.classList.add(...activeTabClasses);
            tabCron.classList.remove(...inactiveTabClasses);
            tabNginx.classList.remove(...activeTabClasses);
            tabNginx.classList.add(...inactiveTabClasses);
        }
    }

    tabNginx.addEventListener('click', () => switchTab('nginx'));
    tabCron.addEventListener('click', () => switchTab('cron'));

    // --- Helper: Copy + Toast ---
    function bindCopy(buttonEl, toastEl, getText) {
        let timer = null;
        buttonEl.addEventListener('click', async function () {
            const text = getText();
            try {
                await navigator.clipboard.writeText(text);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            toastEl.classList.remove('hidden');
            clearTimeout(timer);
            timer = setTimeout(() => toastEl.classList.add('hidden'), 1800);
        });
    }

    // --- Tab 1: Nginx Generator ---
    const nginxDomain = document.getElementById('nginx-domain');
    const nginxRoot = document.getElementById('nginx-root');
    const nginxPhp = document.getElementById('nginx-php');
    const nginxUpload = document.getElementById('nginx-upload');
    const nginxHttps = document.getElementById('nginx-https');
    const nginxGzip = document.getElementById('nginx-gzip');
    const nginxHeaders = document.getElementById('nginx-headers');
    const nginxCache = document.getElementById('nginx-cache');
    const nginxOutput = document.getElementById('nginx-output');
    const nginxFilename = document.getElementById('nginx-filename');

    function renderNginxConfig() {
        const domain = (nginxDomain.value || 'example.com').trim();
        const root = (nginxRoot.value || '/var/www/html/public').trim();
        const phpVer = nginxPhp.value;
        const upload = nginxUpload.value;
        const forceHttps = nginxHttps.checked;
        const enableGzip = nginxGzip.checked;
        const addHeaders = nginxHeaders.checked;
        const enableCache = nginxCache.checked;

        nginxFilename.textContent = `/etc/nginx/sites-available/${domain}.conf`;

        const lines = [];
        if (forceHttps) {
            lines.push(
                'server {',
                '    listen 80;',
                '    listen [::]:80;',
                `    server_name ${domain} www.${domain};`,
                '    return 301 https://$host$request_uri;',
                '}',
                ''
            );
        }

        lines.push('server {');
        if (forceHttps) {
            lines.push(
                '    listen 443 ssl http2;',
                '    listen [::]:443 ssl http2;',
                `    server_name ${domain} www.${domain};`,
                '',
                `    ssl_certificate     /etc/letsencrypt/live/${domain}/fullchain.pem;`,
                `    ssl_certificate_key /etc/letsencrypt/live/${domain}/privkey.pem;`,
                '    ssl_protocols       TLSv1.2 TLSv1.3;'
            );
        } else {
            lines.push(
                '    listen 80;',
                '    listen [::]:80;',
                `    server_name ${domain} www.${domain};`
            );
        }

        lines.push(
            '',
            `    root ${root};`,
            '    index index.php index.html;',
            '    charset utf-8;',
            `    client_max_body_size ${upload};`
        );

        if (addHeaders) {
            lines.push(
                '',
                '    # Essential Security Headers',
                '    add_header X-Frame-Options "SAMEORIGIN" always;',
                '    add_header X-Content-Type-Options "nosniff" always;',
                '    add_header Referrer-Policy "strict-origin-when-cross-origin" always;'
            );
        }

        if (enableGzip) {
            lines.push(
                '',
                '    # Gzip Compression',
                '    gzip on;',
                '    gzip_vary on;',
                '    gzip_comp_level 6;',
                '    gzip_types text/plain text/css application/json application/javascript text/xml application/xml image/svg+xml;'
            );
        }

        if (enableCache) {
            lines.push(
                '',
                '    # Static Asset Browser Caching',
                '    location ~* \\.(css|js|jpg|jpeg|png|gif|ico|svg|woff2?)$ {',
                '        expires 30d;',
                '        add_header Cache-Control "public, immutable";',
                '        access_log off;',
                '        try_files $uri =404;',
                '    }'
            );
        }

        lines.push(
            '',
            '    location / {',
            '        try_files $uri $uri/ /index.php?$query_string;',
            '    }',
            '',
            '    location = /favicon.ico { access_log off; log_not_found off; }',
            '    location = /robots.txt  { access_log off; log_not_found off; }',
            '',
            '    error_page 404 /index.php;',
            '',
            '    location ~ \\.php$ {',
            `        fastcgi_pass unix:/var/run/php/php${phpVer}-fpm.sock;`,
            '        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;',
            '        include fastcgi_params;',
            '        fastcgi_hide_header X-Powered-By;',
            '    }',
            '',
            '    location ~ /\\.(?!well-known).* {',
            '        deny all;',
            '    }',
            '}'
        );

        nginxOutput.textContent = lines.join('\n');
    }

    [nginxDomain, nginxRoot, nginxPhp, nginxUpload, nginxHttps, nginxGzip, nginxHeaders, nginxCache].forEach(el => {
        el.addEventListener('input', renderNginxConfig);
        el.addEventListener('change', renderNginxConfig);
    });

    bindCopy(
        document.getElementById('btn-copy-nginx'),
        document.getElementById('nginx-copy-toast'),
        () => nginxOutput.textContent
    );

    renderNginxConfig();

    // --- Tab 2: Cron Generator ---
    const cronMin = document.getElementById('cron-min');
    const cronHour = document.getElementById('cron-hour');
    const cronDom = document.getElementById('cron-dom');
    const cronMonth = document.getElementById('cron-month');
    const cronDow = document.getElementById('cron-dow');
    const cronCommand = document.getElementById('cron-command');
    const cronOutput = document.getElementById('cron-output');
    const cronHuman = document.getElementById('cron-human');

    const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    function translateCron(min, hour, dom, month, dow) {
        const expr = `${min} ${hour} ${dom} ${month} ${dow}`;
        const presets = {
            '* * * * *': 'Runs every minute',
            '*/5 * * * *': 'Runs every 5 minutes',
            '*/15 * * * *': 'Runs every 15 minutes',
            '0 * * * *': 'Runs every hour at minute 0',
            '0 0 * * *': 'Runs every day at 00:00 (midnight)',
            '0 0 * * 0': 'Runs every Sunday at 00:00',
            '0 0 1 * *': 'Runs on the 1st of every month at 00:00'
        };
        if (presets[expr]) return presets[expr];

        const parts = [];
        if (min.startsWith('*/')) {
            parts.push(`every ${min.slice(2)} minutes`);
        } else if (min === '*') {
            parts.push('every minute');
        } else {
            parts.push(`at minute ${min}`);
        }

        if (hour.startsWith('*/')) {
            parts.push(`every ${hour.slice(2)} hours`);
        } else if (hour !== '*') {
            parts.push(`at ${hour.padStart(2, '0')}:${min === '*' ? '00' : min.padStart(2, '0')}`);
        }

        if (dom !== '*') parts.push(`on day ${dom} of the month`);
        if (month !== '*') parts.push(`in month ${month}`);
        if (dow !== '*') {
            const dowLabel = DAYS[Number(dow)] || dow;
            parts.push(`on ${dowLabel}`);
        }

        const text = parts.join(', ');
        return 'Runs ' + text.charAt(0).toLowerCase() + text.slice(1);
    }

    function renderCron() {
        const min = (cronMin.value || '*').trim();
        const hour = (cronHour.value || '*').trim();
        const dom = (cronDom.value || '*').trim();
        const month = (cronMonth.value || '*').trim();
        const dow = (cronDow.value || '*').trim();
        const cmd = (cronCommand.value || '').trim();

        cronOutput.textContent = `${min} ${hour} ${dom} ${month} ${dow} ${cmd}`.trim();
        cronHuman.textContent = translateCron(min, hour, dom, month, dow);
    }

    [cronMin, cronHour, cronDom, cronMonth, cronDow, cronCommand].forEach(el => {
        el.addEventListener('input', renderCron);
    });

    document.querySelectorAll('.cron-helper').forEach(sel => {
        sel.addEventListener('change', function () {
            const target = document.getElementById(sel.dataset.target);
            if (target) {
                target.value = sel.value;
                renderCron();
            }
        });
    });

    document.querySelectorAll('.cron-preset').forEach(btn => {
        btn.addEventListener('click', function () {
            const [m, h, d, mo, dw] = btn.dataset.cron.split(' ');
            cronMin.value = m;
            cronHour.value = h;
            cronDom.value = d;
            cronMonth.value = mo;
            cronDow.value = dw;
            renderCron();
        });
    });

    bindCopy(
        document.getElementById('btn-copy-cron'),
        document.getElementById('cron-copy-toast'),
        () => cronOutput.textContent
    );

    renderCron();
});
</script>
@endpush
