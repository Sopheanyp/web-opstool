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
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 dark:border-emerald-900/70 bg-emerald-50 dark:bg-emerald-950/50 px-3 py-1 text-xs font-mono font-medium text-emerald-700 dark:text-emerald-300">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                100% Client-Side &middot; Web Crypto API
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                Zero Server Requests
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            Password Generator &amp; <span class="text-indigo-600 dark:text-indigo-400">Strength Analyzer</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Generate cryptographically random passwords locally in your browser using <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">window.crypto.getRandomValues()</code>, and audit any password's entropy bits and brute-force resistance in real time.
        </p>
    </section>

    {{-- Two-Column Tool Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Section A: Cryptographic Password Generator --}}
        <section aria-labelledby="generator-heading" class="lg:col-span-7 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h2 id="generator-heading" class="text-lg font-semibold text-slate-900 dark:text-white">
                        Cryptographic Password Generator
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Auto-updates instantaneously when options change
                    </p>
                </div>
                <span id="copy-toast"
                      role="status"
                      aria-live="polite"
                      class="hidden items-center gap-1 rounded-md bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-200 dark:border-emerald-800 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                    Copied!
                </span>
            </div>

            {{-- Password Display Box --}}
            <div class="relative flex items-center rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 p-2 sm:p-2.5 focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-500/20">
                <input id="generated-password"
                       type="text"
                       readonly
                       aria-label="Generated password"
                       class="w-full bg-transparent px-2.5 py-2 font-mono text-base sm:text-xl font-medium tracking-wide text-slate-900 dark:text-emerald-300 focus:outline-none select-all">

                <div class="flex items-center gap-1.5 shrink-0 pl-2">
                    <button id="btn-regenerate"
                            type="button"
                            title="Regenerate password"
                            aria-label="Regenerate password"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                    </button>

                    <button id="btn-copy"
                            type="button"
                            class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                        </svg>
                        <span>Copy</span>
                    </button>
                </div>
            </div>

            {{-- Length Slider --}}
            <div class="mt-6">
                <div class="flex items-center justify-between mb-2">
                    <label for="pw-length" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Password Length
                    </label>
                    <span id="pw-length-badge"
                          class="inline-flex items-center justify-center rounded-md bg-indigo-50 dark:bg-indigo-950/70 border border-indigo-200 dark:border-indigo-800/80 px-2.5 py-0.5 font-mono text-sm font-semibold text-indigo-700 dark:text-indigo-300">
                        16
                    </span>
                </div>
                <input id="pw-length"
                       type="range"
                       min="8"
                       max="64"
                       value="16"
                       class="w-full h-2 rounded-lg appearance-none cursor-pointer bg-slate-200 dark:bg-slate-800 accent-indigo-600">
                <div class="flex justify-between text-xs font-mono text-slate-400 dark:text-slate-500 mt-1">
                    <span>8</span>
                    <span>24</span>
                    <span>40</span>
                    <span>64</span>
                </div>
            </div>

            {{-- Character Set Checkboxes --}}
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-3 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Uppercase <span class="font-mono text-xs text-slate-400">(A-Z)</span>
                    </span>
                    <input id="opt-uppercase" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-3 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Lowercase <span class="font-mono text-xs text-slate-400">(a-z)</span>
                    </span>
                    <input id="opt-lowercase" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-3 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Numbers <span class="font-mono text-xs text-slate-400">(0-9)</span>
                    </span>
                    <input id="opt-numbers" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-3 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        Symbols <span class="font-mono text-xs text-slate-400">(!@#$%...)</span>
                    </span>
                    <input id="opt-symbols" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <label class="sm:col-span-2 flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 px-4 py-3 cursor-pointer hover:border-indigo-400/60 transition-colors">
                    <div>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                            Exclude Ambiguous Characters
                        </span>
                        <span class="ml-1.5 font-mono text-xs text-slate-400">(l, 1, I, O, 0)</span>
                    </div>
                    <input id="opt-no-ambiguous" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>
            </div>

            <div class="mt-4 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>Generated entropy: <strong id="generated-entropy" class="font-mono text-slate-700 dark:text-slate-200">—</strong></span>
                <button id="btn-send-to-analyzer" type="button" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                    Test in Strength Analyzer &rarr;
                </button>
            </div>
        </section>

        {{-- Section B: Real-Time Password Strength Analyzer --}}
        <section aria-labelledby="analyzer-heading" class="lg:col-span-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
            <h2 id="analyzer-heading" class="text-lg font-semibold text-slate-900 dark:text-white">
                Real-Time Strength Analyzer
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 mb-5">
                Evaluated locally in memory — never logged or transmitted
            </p>

            {{-- Password Input with Show/Hide Toggle --}}
            <div class="relative">
                <label for="analyzer-input" class="sr-only">Password to analyze</label>
                <input id="analyzer-input"
                       type="password"
                       autocomplete="off"
                       spellcheck="false"
                       placeholder="Type or paste any password to audit..."
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 pl-4 pr-12 py-3 font-mono text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">

                <button id="btn-toggle-visibility"
                        type="button"
                        aria-label="Show password"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg id="icon-eye-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg id="icon-eye-closed" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>

            {{-- Strength Meter --}}
            <div class="mt-5">
                <div class="flex items-center justify-between text-xs font-medium mb-1.5">
                    <span class="text-slate-500 dark:text-slate-400">Strength Rating</span>
                    <span id="strength-label" class="font-mono font-semibold text-slate-500 dark:text-slate-400">Waiting for input</span>
                </div>
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                    <div id="strength-bar" class="h-full w-0 rounded-full bg-slate-400 transition-all duration-300"></div>
                </div>
            </div>

            {{-- Metrics Grid --}}
            <dl class="mt-5 grid grid-cols-3 gap-3 text-center">
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Pool Size</dt>
                    <dd id="metric-pool" class="mt-1 font-mono text-base font-semibold text-slate-900 dark:text-white">0</dd>
                </div>
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Entropy</dt>
                    <dd id="metric-entropy" class="mt-1 font-mono text-base font-semibold text-slate-900 dark:text-white">0 bits</dd>
                </div>
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-3">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Crack Time</dt>
                    <dd id="metric-crack-time" class="mt-1 font-mono text-xs sm:text-sm font-semibold text-slate-900 dark:text-white">—</dd>
                </div>
            </dl>

            {{-- Actionable Tips --}}
            <div class="mt-5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                    Actionable Tips
                </h3>
                <ul id="analyzer-tips" class="space-y-1.5 text-sm text-slate-600 dark:text-slate-300">
                    <li class="text-slate-400 dark:text-slate-500 text-xs">Enter a password above to see tailored security recommendations.</li>
                </ul>
            </div>
        </section>
    </div>

    {{-- Monetization: Affiliate CTA --}}
    @if(config('app.show_affiliates') && filled(config('services.affiliates.password')) && config('services.affiliates.password') !== '#')
        <div class="mt-8">
            <x-affiliate-cta tool="password" />
        </div>
    @endif

    {{-- Internal Link Banner to HTTP Security Headers Checker --}}
    <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/70 text-indigo-600 dark:text-indigo-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Hardening a Web Application?</h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-0.5">
                    Strong credentials are only half the story. Audit your site's HSTS, CSP, and cookie security with our HTTP Security Headers Checker.
                </p>
            </div>
        </div>
        <a href="{{ route('tools.headers') }}"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <span>Check Security Headers</span>
            <span>&rarr;</span>
        </a>
    </div>

    {{-- In-Content Ad Slot --}}
    <x-ad-slot type="in_content" />

    {{-- SEO Content Section (AdSense Compliance: 400+ words) --}}
    <article class="mt-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 sm:p-8 space-y-8 text-slate-600 dark:text-slate-300 leading-relaxed">
        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">How Password Entropy Works</h2>
            <p>
                Password entropy is a mathematical measure of unpredictability, expressed in <strong>bits</strong>. Every additional bit of entropy doubles the number of possible combinations an attacker must test during a brute-force or credential-stuffing attack. Rather than relying on arbitrary rules like "must contain one special character," security engineers evaluate password strength using the formula <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">Entropy = L &times; log2(R)</code>, where <strong>L</strong> is the password length and <strong>R</strong> is the size of the character pool.
            </p>
            <p>
                For example, an 8-character password using only lowercase letters (<code class="font-mono text-sm">R = 26</code>) yields roughly 37.6 bits of entropy—around 208 billion combinations, which modern GPU clusters can exhaust in seconds. Increasing the length to 16 characters and mixing uppercase letters, lowercase letters, digits, and symbols expands the pool size to 94 characters, pushing entropy above <strong>104 bits</strong>. At that scale, even a distributed cluster testing 10 billion guesses per second would require trillions of years to brute-force.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Why Client-Side Generation Protects Your Privacy</h2>
            <p>
                Many online password utilities generate strings on a remote backend and send them back over the network. Even over HTTPS, server-side generation introduces unnecessary trust assumptions: access logs, reverse proxies, application caches, or misconfigured telemetry could inadvertently record sensitive credentials.
            </p>
            <p>
                OpsTools eliminates that risk by running 100% locally inside your browser. Our generator calls the W3C standard <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">window.crypto.getRandomValues()</code> API, which draws cryptographically secure pseudo-random bytes directly from your operating system's entropy pool (such as <code class="font-mono text-sm">/dev/urandom</code> on Linux/macOS or CNG on Windows). We apply rejection sampling to avoid modulo bias and shuffle characters with Fisher-Yates so no position is predictable. Zero network requests are made when you generate or analyze a password.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>

            <div class="space-y-3">
                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>What is the minimum recommended password length?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        For general accounts, aim for at least <strong>14 to 16 characters</strong> with a mixed character pool (around 90+ bits of entropy). For high-value targets such as root SSH keys, database master passwords, or password manager vaults, use <strong>20 to 32 characters</strong>.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Why should I exclude ambiguous characters like l, 1, I, O, and 0?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        When configuring servers over a terminal, reading recovery codes from a phone, or typing credentials into a BIOS/KVM console without copy-paste, visually similar glyphs (<code class="font-mono text-xs">l</code> vs <code class="font-mono text-xs">1</code> vs <code class="font-mono text-xs">I</code>, and <code class="font-mono text-xs">O</code> vs <code class="font-mono text-xs">0</code>) frequently cause lockouts. Excluding those 5 characters slightly reduces the pool size while dramatically improving human readability.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Does the Strength Analyzer send my password to your server?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        No. All password generation (via <code class="font-mono text-xs">window.crypto.getRandomValues</code>), entropy calculations, pool size checks, and crack-time estimates run strictly in client-side JavaScript inside your browser tab.
                    </p>
                </details>
            </div>
        </section>
    </article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const SETS = {
        uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        lowercase: 'abcdefghijklmnopqrstuvwxyz',
        numbers: '0123456789',
        symbols: '!@#$%^&*()-_=+[]{};:,.<>?'
    };
    const AMBIGUOUS_REGEX = /[l1IO0]/g;

    // Generator elements
    const outputEl = document.getElementById('generated-password');
    const lengthSlider = document.getElementById('pw-length');
    const lengthBadge = document.getElementById('pw-length-badge');
    const optUpper = document.getElementById('opt-uppercase');
    const optLower = document.getElementById('opt-lowercase');
    const optNumbers = document.getElementById('opt-numbers');
    const optSymbols = document.getElementById('opt-symbols');
    const optNoAmbiguous = document.getElementById('opt-no-ambiguous');
    const btnCopy = document.getElementById('btn-copy');
    const btnRegenerate = document.getElementById('btn-regenerate');
    const copyToast = document.getElementById('copy-toast');
    const generatedEntropyEl = document.getElementById('generated-entropy');
    const btnSendToAnalyzer = document.getElementById('btn-send-to-analyzer');

    // Analyzer elements
    const analyzerInput = document.getElementById('analyzer-input');
    const btnToggleVis = document.getElementById('btn-toggle-visibility');
    const iconEyeOpen = document.getElementById('icon-eye-open');
    const iconEyeClosed = document.getElementById('icon-eye-closed');
    const strengthLabel = document.getElementById('strength-label');
    const strengthBar = document.getElementById('strength-bar');
    const metricPool = document.getElementById('metric-pool');
    const metricEntropy = document.getElementById('metric-entropy');
    const metricCrackTime = document.getElementById('metric-crack-time');
    const analyzerTips = document.getElementById('analyzer-tips');

    const charCheckboxes = [optUpper, optLower, optNumbers, optSymbols];

    /**
     * Unbiased random integer in [0, max) using window.crypto.getRandomValues().
     */
    function secureRandomInt(max) {
        const array = new Uint32Array(1);
        const limit = Math.floor(0x100000000 / max) * max;
        let rand;
        do {
            window.crypto.getRandomValues(array);
            rand = array[0];
        } while (rand >= limit);
        return rand % max;
    }

    function getActivePools() {
        const excludeAmbiguous = optNoAmbiguous.checked;
        const active = [];
        if (optUpper.checked) active.push(excludeAmbiguous ? SETS.uppercase.replace(AMBIGUOUS_REGEX, '') : SETS.uppercase);
        if (optLower.checked) active.push(excludeAmbiguous ? SETS.lowercase.replace(AMBIGUOUS_REGEX, '') : SETS.lowercase);
        if (optNumbers.checked) active.push(excludeAmbiguous ? SETS.numbers.replace(AMBIGUOUS_REGEX, '') : SETS.numbers);
        if (optSymbols.checked) active.push(SETS.symbols);
        return active.filter(s => s.length > 0);
    }

    function generatePassword() {
        const length = parseInt(lengthSlider.value, 10);
        lengthBadge.textContent = String(length);

        const pools = getActivePools();
        if (pools.length === 0) return;

        const combinedPool = pools.join('');
        const chars = [];

        // Guarantee at least one character from each enabled pool
        for (const pool of pools) {
            chars.push(pool[secureRandomInt(pool.length)]);
        }

        // Fill remaining length from combined pool
        while (chars.length < length) {
            chars.push(combinedPool[secureRandomInt(combinedPool.length)]);
        }

        // Fisher-Yates shuffle using CSPRNG
        for (let i = chars.length - 1; i > 0; i--) {
            const j = secureRandomInt(i + 1);
            [chars[i], chars[j]] = [chars[j], chars[i]];
        }

        const password = chars.join('');
        outputEl.value = password;

        const entropy = length * Math.log2(combinedPool.length);
        generatedEntropyEl.textContent = `${entropy.toFixed(1)} bits`;
    }

    // Ensure at least one character set stays checked
    charCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const checkedCount = charCheckboxes.filter(c => c.checked).length;
            if (checkedCount === 0) {
                cb.checked = true;
                return;
            }
            generatePassword();
        });
    });

    lengthSlider.addEventListener('input', generatePassword);
    optNoAmbiguous.addEventListener('change', generatePassword);
    btnRegenerate.addEventListener('click', generatePassword);

    let toastTimer = null;
    btnCopy.addEventListener('click', async function () {
        if (!outputEl.value) return;
        try {
            await navigator.clipboard.writeText(outputEl.value);
        } catch (_) {
            outputEl.select();
            document.execCommand('copy');
        }
        copyToast.classList.remove('hidden');
        copyToast.classList.add('inline-flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            copyToast.classList.add('hidden');
            copyToast.classList.remove('inline-flex');
        }, 1800);
    });

    btnSendToAnalyzer.addEventListener('click', function () {
        analyzerInput.value = outputEl.value;
        analyzePassword(analyzerInput.value);
        analyzerInput.focus();
    });

    btnToggleVis.addEventListener('click', function () {
        const isHidden = analyzerInput.type === 'password';
        analyzerInput.type = isHidden ? 'text' : 'password';
        btnToggleVis.setAttribute('aria-pressed', String(isHidden));
        btnToggleVis.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        iconEyeOpen.classList.toggle('hidden', isHidden);
        iconEyeClosed.classList.toggle('hidden', !isHidden);
    });

    function formatCrackTime(entropyBits) {
        if (entropyBits <= 0) return '—';
        // Assume 10^10 (10 billion) guesses/sec for an offline GPU rig
        const guessesPerSec = 1e10;
        const seconds = Math.pow(2, entropyBits - 1) / guessesPerSec;

        if (seconds < 1) return 'Instant';
        if (seconds < 60) return `${Math.round(seconds)} sec`;
        const minutes = seconds / 60;
        if (minutes < 60) return `${Math.round(minutes)} min`;
        const hours = minutes / 60;
        if (hours < 24) return `${Math.round(hours)} hrs`;
        const days = hours / 24;
        if (days < 365) return `${Math.round(days)} days`;
        const years = days / 365.25;
        if (years < 1e3) return `${Math.round(years)} yrs`;
        if (years < 1e6) return `${(years / 1e3).toFixed(1)}K yrs`;
        if (years < 1e9) return `${(years / 1e6).toFixed(1)}M yrs`;
        if (years < 1e12) return `${(years / 1e9).toFixed(1)}B yrs`;
        return 'Centuries+';
    }

    function analyzePassword(pw) {
        if (!pw) {
            strengthLabel.textContent = 'Waiting for input';
            strengthLabel.className = 'font-mono font-semibold text-slate-500 dark:text-slate-400';
            strengthBar.style.width = '0%';
            strengthBar.className = 'h-full w-0 rounded-full bg-slate-400 transition-all duration-300';
            metricPool.textContent = '0';
            metricEntropy.textContent = '0 bits';
            metricCrackTime.textContent = '—';
            analyzerTips.innerHTML = '<li class="text-slate-400 dark:text-slate-500 text-xs">Enter a password above to see tailored security recommendations.</li>';
            return;
        }

        const hasLower = /[a-z]/.test(pw);
        const hasUpper = /[A-Z]/.test(pw);
        const hasNumber = /[0-9]/.test(pw);
        const hasSymbol = /[^a-zA-Z0-9]/.test(pw);

        let poolSize = 0;
        if (hasLower) poolSize += 26;
        if (hasUpper) poolSize += 26;
        if (hasNumber) poolSize += 10;
        if (hasSymbol) poolSize += 32;

        const entropy = pw.length * Math.log2(Math.max(poolSize, 1));
        metricPool.textContent = String(poolSize);
        metricEntropy.textContent = `${entropy.toFixed(1)} bits`;
        metricCrackTime.textContent = formatCrackTime(entropy);

        // Determine rating
        let label = 'Weak';
        let width = '25%';
        let barColor = 'bg-rose-500';
        let textColor = 'text-rose-600 dark:text-rose-400';

        if (entropy >= 90) {
            label = 'Very Strong';
            width = '100%';
            barColor = 'bg-emerald-500';
            textColor = 'text-emerald-600 dark:text-emerald-400';
        } else if (entropy >= 65) {
            label = 'Strong';
            width = '75%';
            barColor = 'bg-indigo-500';
            textColor = 'text-indigo-600 dark:text-indigo-400';
        } else if (entropy >= 45) {
            label = 'Fair';
            width = '50%';
            barColor = 'bg-amber-500';
            textColor = 'text-amber-600 dark:text-amber-400';
        }

        strengthLabel.textContent = label;
        strengthLabel.className = `font-mono font-semibold ${textColor}`;
        strengthBar.style.width = width;
        strengthBar.className = `h-full rounded-full transition-all duration-300 ${barColor}`;

        // Actionable tips
        const tips = [];
        if (pw.length < 14) tips.push('Increase length to 14+ characters for stronger brute-force resistance.');
        if (!hasUpper) tips.push('Add uppercase letters (A-Z) to expand the character pool.');
        if (!hasLower) tips.push('Add lowercase letters (a-z) to increase unpredictability.');
        if (!hasNumber) tips.push('Include numbers (0-9).');
        if (!hasSymbol) tips.push('Add symbols (!@#$%^&*) to significantly boost entropy.');
        if (/(.)\1{2,}/.test(pw)) tips.push('Avoid repeating the same character 3+ times in a row.');

        if (tips.length === 0) {
            analyzerTips.innerHTML = '<li class="flex items-center gap-2 text-emerald-600 dark:text-emerald-400 text-xs font-medium">&#10003; Excellent length and character diversity.</li>';
        } else {
            analyzerTips.innerHTML = tips.map(tip =>
                `<li class="flex items-start gap-2 text-xs text-slate-600 dark:text-slate-300"><span class="text-indigo-500 mt-0.5">&bull;</span><span>${tip}</span></li>`
            ).join('');
        }
    }

    analyzerInput.addEventListener('input', function () {
        analyzePassword(analyzerInput.value);
    });

    // Initial generation on page load
    generatePassword();
});
</script>
@endpush
