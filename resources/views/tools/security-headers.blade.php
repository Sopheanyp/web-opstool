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
                HTTP Security Audit
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                HSTS &middot; CSP &middot; X-Frame &middot; Permissions
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            HTTP Security Headers &amp; <span class="text-indigo-600 dark:text-indigo-400">Status Checker</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Scan any public URL to inspect its HTTP status code, response latency, and 6 essential browser security headers with an instant security grade and remediation tips.
        </p>
    </section>

    {{-- URL Scanner Form Card --}}
    <section aria-labelledby="headers-form-heading" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
        <h2 id="headers-form-heading" class="sr-only">Scan HTTP Security Headers</h2>

        <form id="headers-form" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label for="headers-url" class="sr-only">Target URL</label>
                <input id="headers-url"
                       name="url"
                       type="text"
                       required
                       autocomplete="off"
                       spellcheck="false"
                       placeholder="https://example.com"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-4 py-3 font-mono text-sm sm:text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <button id="headers-submit"
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed transition-colors shrink-0">
                <svg id="headers-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span id="headers-btn-text">Scan Headers</span>
            </button>
        </form>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
            <span>Quick examples:</span>
            <button type="button" data-url="https://github.com" class="headers-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">github.com</button>
            <span>&middot;</span>
            <button type="button" data-url="https://cloudflare.com" class="headers-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">cloudflare.com</button>
            <span>&middot;</span>
            <button type="button" data-url="https://laravel.com" class="headers-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">laravel.com</button>
        </div>

        {{-- Error Alert --}}
        <div id="headers-error"
             role="alert"
             class="hidden mt-5 rounded-xl border border-rose-200 dark:border-rose-900/70 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-700 dark:text-rose-300">
        </div>
    </section>

    {{-- Scan Results --}}
    <section id="headers-results" aria-live="polite" class="hidden mt-6 space-y-6">
        {{-- Summary Banner: Grade + Status Code + Response Time --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div id="grade-badge" class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl font-mono text-2xl font-bold shadow-sm"></div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Security Grade</p>
                    <h3 id="result-url" class="mt-0.5 font-mono text-sm sm:text-base font-semibold text-slate-900 dark:text-white break-all"></h3>
                    <p id="result-summary" class="mt-1 text-xs text-slate-500 dark:text-slate-400"></p>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-4 shrink-0">
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 px-4 py-3 text-center">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-400">HTTP Status</dt>
                    <dd id="result-status" class="mt-1 font-mono text-lg font-bold text-slate-900 dark:text-white"></dd>
                </div>
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 px-4 py-3 text-center">
                    <dt class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Latency</dt>
                    <dd id="result-latency" class="mt-1 font-mono text-lg font-bold text-slate-900 dark:text-white"></dd>
                </div>
            </dl>
        </div>

        {{-- Security Headers Checklist --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-4">
                Security Headers Audit Checklist
            </h3>
            <div id="headers-checklist" class="space-y-3"></div>
        </div>

        {{-- Collapsible Raw Response Headers --}}
        <details class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 shadow-sm overflow-hidden group">
            <summary class="cursor-pointer select-none px-6 py-4 text-sm font-semibold text-slate-900 dark:text-white flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                <span>View Raw HTTP Response Headers</span>
                <span class="font-mono text-xs text-slate-400 group-open:hidden">Expand +</span>
                <span class="font-mono text-xs text-slate-400 hidden group-open:inline">Collapse &minus;</span>
            </summary>
            <div class="border-t border-slate-200 dark:border-slate-800 bg-slate-950 p-5 overflow-x-auto">
                <pre id="raw-headers-output" class="font-mono text-xs leading-relaxed text-slate-200"></pre>
            </div>
        </details>
    </section>

    {{-- Monetization: Affiliate CTA --}}
    @if(config('app.show_affiliates') && filled(config('services.affiliates.security_headers')) && config('services.affiliates.security_headers') !== '#')
        <div class="mt-8">
            <x-affiliate-cta tool="headers" />
        </div>
    @endif

    {{-- Internal Link Banner to Nginx Server Block Generator --}}
    <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/70 text-indigo-600 dark:text-indigo-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Missing Security Headers on Your Server?</h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-0.5">
                    Generate a production-ready Nginx server block with built-in security headers using our Server Config Generator.
                </p>
            </div>
        </div>
        <a href="{{ route('tools.server-config') }}"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <span>Open Nginx Generator</span>
            <span>&rarr;</span>
        </a>
    </div>

    {{-- In-Content Ad Slot --}}
    <x-ad-slot type="in_content" />

    {{-- SEO Content Section (AdSense Compliance: 400+ words) --}}
    <article class="mt-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 sm:p-8 space-y-8 text-slate-600 dark:text-slate-300 leading-relaxed">
        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Hardening Web Applications with HTTP Security Headers</h2>
            <p>
                HTTP security headers are response directives sent by your web server or reverse proxy that instruct modern browsers how to handle your site's content safely. Even when an application runs over HTTPS and validates user input, missing security headers leave visitors exposed to clickjacking, cross-site scripting (XSS), MIME-type confusion, and protocol downgrade attacks.
            </p>
            <p>
                A strong baseline starts with <strong>Strict-Transport-Security (HSTS)</strong>, which forces browsers to connect exclusively over HTTPS, and <strong>Content-Security-Policy (CSP)</strong>, which restricts which scripts, styles, and frames may load. Pairing those with <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">X-Frame-Options: SAMEORIGIN</code>, <code class="font-mono text-sm">X-Content-Type-Options: nosniff</code>, <code class="font-mono text-sm">Referrer-Policy</code>, and <code class="font-mono text-sm">Permissions-Policy</code> creates robust defense-in-depth with minimal configuration overhead.
            </p>
            <p>
                In production stacks using Nginx, Apache, or Cloudflare, these headers can be injected globally at the edge or reverse-proxy layer so every HTML response and static asset inherits consistent protection without duplicating middleware logic across services.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>

            <div class="space-y-3">
                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>How is the Security Grade (A+ to F) calculated?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        We evaluate 6 core security headers: <code class="font-mono text-xs">Strict-Transport-Security</code>, <code class="font-mono text-xs">Content-Security-Policy</code>, <code class="font-mono text-xs">X-Frame-Options</code>, <code class="font-mono text-xs">X-Content-Type-Options</code>, <code class="font-mono text-xs">Referrer-Policy</code>, and <code class="font-mono text-xs">Permissions-Policy</code>. Sites with all 6 earn an <strong>A+</strong>, 5 earn an <strong>A</strong>, 4 earn a <strong>B</strong>, 3 earn a <strong>C</strong>, 1–2 earn a <strong>D</strong>, and 0 earn an <strong>F</strong>.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Will adding Content-Security-Policy break my existing site?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        A strict CSP can block inline scripts or third-party analytics if not whitelisted. Start by deploying <code class="font-mono text-xs">Content-Security-Policy-Report-Only</code> in staging to identify required origins before enforcing the policy in production.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Where should I add security headers in a Laravel + Nginx stack?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        You can add them directly inside your Nginx <code class="font-mono text-xs">server</code> block using <code class="font-mono text-xs">add_header ... always;</code> or via Laravel middleware. Configuring them in Nginx ensures static files and error pages also receive the headers.
                    </p>
                </details>
            </div>
        </section>
    </article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('headers-form');
    const urlInput = document.getElementById('headers-url');
    const submitBtn = document.getElementById('headers-submit');
    const spinner = document.getElementById('headers-spinner');
    const btnText = document.getElementById('headers-btn-text');
    const errorBox = document.getElementById('headers-error');
    const resultsSection = document.getElementById('headers-results');

    const gradeBadge = document.getElementById('grade-badge');
    const resultUrl = document.getElementById('result-url');
    const resultSummary = document.getElementById('result-summary');
    const resultStatus = document.getElementById('result-status');
    const resultLatency = document.getElementById('result-latency');
    const checklistEl = document.getElementById('headers-checklist');
    const rawOutputEl = document.getElementById('raw-headers-output');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const GRADE_THEMES = {
        'A+': 'bg-emerald-600 text-white',
        'A': 'bg-emerald-500 text-white',
        'B': 'bg-indigo-600 text-white',
        'C': 'bg-amber-500 text-white',
        'D': 'bg-orange-500 text-white',
        'F': 'bg-rose-600 text-white'
    };

    function setLoading(loading) {
        submitBtn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        btnText.textContent = loading ? 'Scanning...' : 'Scan Headers';
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
        resultsSection.classList.add('hidden');
    }

    function renderResults(data) {
        errorBox.classList.add('hidden');

        gradeBadge.textContent = data.grade;
        gradeBadge.className = `inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl font-mono text-2xl font-bold shadow-sm ${GRADE_THEMES[data.grade] || 'bg-slate-600 text-white'}`;

        resultUrl.textContent = data.url;
        resultSummary.textContent = `${data.present_count} of ${data.total_count} recommended security headers configured.`;
        resultStatus.textContent = String(data.status_code);
        resultLatency.textContent = `${data.response_time_ms} ms`;

        checklistEl.innerHTML = '';
        (data.headers || []).forEach(item => {
            const isPresent = item.status === 'present';
            const card = document.createElement('div');
            card.className = `rounded-xl border p-4 ${isPresent
                ? 'border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/50 dark:bg-emerald-950/20'
                : 'border-rose-200 dark:border-rose-900/60 bg-rose-50/50 dark:bg-rose-950/20'}`;

            const topRow = document.createElement('div');
            topRow.className = 'flex flex-wrap items-center justify-between gap-2';

            const left = document.createElement('div');
            left.className = 'flex items-center gap-2.5';

            const icon = document.createElement('span');
            icon.className = `inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold ${isPresent
                ? 'bg-emerald-600 text-white'
                : 'bg-rose-600 text-white'}`;
            icon.innerHTML = isPresent ? '&#10003;' : '!';

            const nameEl = document.createElement('span');
            nameEl.className = 'font-mono text-sm font-semibold text-slate-900 dark:text-white';
            nameEl.textContent = item.name;

            left.append(icon, nameEl);

            const statusPill = document.createElement('span');
            statusPill.className = `rounded-md px-2 py-0.5 font-mono text-xs font-semibold uppercase ${isPresent
                ? 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-200'
                : 'bg-rose-100 dark:bg-rose-900/60 text-rose-800 dark:text-rose-200'}`;
            statusPill.textContent = isPresent ? 'Present' : 'Missing';

            topRow.append(left, statusPill);
            card.appendChild(topRow);

            const detail = document.createElement('p');
            if (isPresent) {
                detail.className = 'mt-2 font-mono text-xs text-slate-700 dark:text-slate-300 break-all bg-white/80 dark:bg-slate-950/70 rounded-lg px-3 py-2 border border-slate-200/80 dark:border-slate-800';
                detail.textContent = item.value;
            } else {
                detail.className = 'mt-2 text-xs sm:text-sm text-rose-800 dark:text-rose-200';
                detail.textContent = item.advice;
            }
            card.appendChild(detail);

            checklistEl.appendChild(card);
        });

        const rawLines = Object.entries(data.raw_headers || {}).map(([k, v]) => `${k}: ${v}`);
        rawOutputEl.textContent = rawLines.length > 0 ? rawLines.join('\n') : 'No headers returned.';

        resultsSection.classList.remove('hidden');
    }

    async function runScan(url) {
        setLoading(true);
        errorBox.classList.add('hidden');

        try {
            const response = await fetch('/api/security-headers', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ url })
            });

            const payload = await response.json();

            if (!response.ok) {
                const msg = payload?.errors?.url?.[0] || payload?.message || 'Unable to scan target URL.';
                showError(msg);
                return;
            }

            renderResults(payload);
        } catch (_) {
            showError('Network error while scanning security headers. Please try again.');
        } finally {
            setLoading(false);
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const url = urlInput.value.trim();
        if (!url) {
            showError('Please enter a URL or domain name (e.g. https://example.com).');
            return;
        }
        runScan(url);
    });

    document.querySelectorAll('.headers-example').forEach(btn => {
        btn.addEventListener('click', function () {
            urlInput.value = btn.dataset.url;
            runScan(btn.dataset.url);
        });
    });
});
</script>
@endpush
