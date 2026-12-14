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
                DNS Record Inspector
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                A &middot; AAAA &middot; CNAME &middot; MX &middot; TXT &middot; NS
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            DNS &amp; Propagation <span class="text-indigo-600 dark:text-indigo-400">Lookup Tool</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Query live DNS records for any public domain, inspect TTL values and MX priorities, and verify mail, SPF/DMARC, and nameserver configurations.
        </p>
    </section>

    {{-- Lookup Form Card --}}
    <section aria-labelledby="dns-form-heading" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
        <h2 id="dns-form-heading" class="sr-only">Lookup DNS Records</h2>

        <form id="dns-form" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label for="dns-domain" class="sr-only">Domain Name</label>
                <input id="dns-domain"
                       name="domain"
                       type="text"
                       required
                       autocomplete="off"
                       spellcheck="false"
                       placeholder="example.com"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-4 py-3 font-mono text-sm sm:text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <div class="sm:w-40">
                <label for="dns-type" class="sr-only">Record Type</label>
                <select id="dns-type"
                        name="type"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-3.5 py-3 font-mono text-sm sm:text-base text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="ALL" selected>ALL</option>
                    <option value="A">A</option>
                    <option value="AAAA">AAAA</option>
                    <option value="CNAME">CNAME</option>
                    <option value="MX">MX</option>
                    <option value="TXT">TXT</option>
                    <option value="NS">NS</option>
                </select>
            </div>

            <button id="dns-submit"
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed transition-colors shrink-0">
                <svg id="dns-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span id="dns-btn-text">Lookup DNS</span>
            </button>
        </form>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
            <span>Quick examples:</span>
            <button type="button" data-domain="google.com" class="dns-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">google.com</button>
            <span>&middot;</span>
            <button type="button" data-domain="cloudflare.com" class="dns-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">cloudflare.com</button>
            <span>&middot;</span>
            <button type="button" data-domain="github.com" class="dns-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">github.com</button>
        </div>

        {{-- Error Alert --}}
        <div id="dns-error"
             role="alert"
             class="hidden mt-5 rounded-xl border border-rose-200 dark:border-rose-900/70 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-700 dark:text-rose-300">
        </div>
    </section>

    {{-- Results Table --}}
    <section id="dns-results" aria-live="polite" class="hidden mt-6">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 shadow-sm overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-800 px-6 py-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                        DNS Records for <span id="dns-result-domain" class="font-mono text-indigo-600 dark:text-indigo-400"></span>
                    </h3>
                </div>
                <span id="dns-result-count" class="rounded-md bg-slate-100 dark:bg-slate-800 px-2.5 py-1 font-mono text-xs text-slate-600 dark:text-slate-300"></span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-950/70 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Type</th>
                            <th scope="col" class="px-5 py-3.5">Host</th>
                            <th scope="col" class="px-5 py-3.5">Value</th>
                            <th scope="col" class="px-5 py-3.5">Priority</th>
                            <th scope="col" class="px-5 py-3.5">TTL</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Copy</th>
                        </tr>
                    </thead>
                    <tbody id="dns-table-body" class="divide-y divide-slate-200 dark:divide-slate-800 bg-white dark:bg-slate-900/40"></tbody>
                </table>
            </div>

            <div id="dns-empty" class="hidden px-6 py-8 text-center text-sm text-slate-500 dark:text-slate-400">
                No DNS records of the selected type were returned for this domain.
            </div>
        </div>
    </section>

    {{-- Monetization: Affiliate CTA --}}
    @if(config('app.show_affiliates') && filled(config('services.affiliates.dns')) && config('services.affiliates.dns') !== '#')
        <div class="mt-8">
            <x-affiliate-cta tool="dns" />
        </div>
    @endif

    {{-- Internal Link Banner to SSL Checker --}}
    <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/70 text-indigo-600 dark:text-indigo-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Migrated Your Domain to a New Server?</h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-0.5">
                    After updating your A or CNAME records, verify that your SSL/TLS certificate is valid and active with our SSL Checker.
                </p>
            </div>
        </div>
        <a href="{{ route('tools.ssl') }}"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <span>Check SSL Certificate</span>
            <span>&rarr;</span>
        </a>
    </div>

    {{-- In-Content Ad Slot --}}
    <x-ad-slot type="in_content" />

    {{-- SEO Content Section (AdSense Compliance: 400+ words) --}}
    <article class="mt-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 sm:p-8 space-y-8 text-slate-600 dark:text-slate-300 leading-relaxed">
        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Understanding DNS Record Types (A, CNAME, MX, TXT, NS)</h2>
            <p>
                The Domain Name System (DNS) translates human-friendly domain names into machine-routable IP addresses and service metadata. Each record type serves a distinct operational purpose:
            </p>
            <ul class="list-disc pl-6 space-y-1.5 text-sm sm:text-base">
                <li><strong>A &amp; AAAA Records:</strong> Map a hostname directly to an IPv4 (<code class="font-mono text-xs">A</code>) or IPv6 (<code class="font-mono text-xs">AAAA</code>) address.</li>
                <li><strong>CNAME (Canonical Name):</strong> Aliases one hostname to another target domain, commonly used for CDN endpoints and SaaS subdomains.</li>
                <li><strong>MX (Mail Exchange):</strong> Directs incoming email to mail servers along with a numeric <em>priority</em> value—lower numbers are tried first.</li>
                <li><strong>TXT Records:</strong> Store arbitrary text strings used for domain ownership verification, SPF sender policies, DKIM keys, and DMARC rules.</li>
                <li><strong>NS (Nameserver):</strong> Delegates authoritative DNS management for a domain to specific DNS provider nameservers.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">How DNS Propagation Works</h2>
            <p>
                When you update a DNS record at your registrar or DNS host, the change does not appear everywhere instantaneously. Recursive resolvers (such as ISP DNS servers, <code class="font-mono text-sm">1.1.1.1</code>, and <code class="font-mono text-sm">8.8.8.8</code>) cache responses for the duration specified by the record's <strong>TTL (Time To Live)</strong> in seconds.
            </p>
            <p>
                If an <code class="font-mono text-sm">A</code> record has a TTL of <code class="font-mono text-sm">3600</code> (1 hour), resolvers that recently queried your domain will continue serving the old IP until their cached entry expires. Best practice before a planned server migration is to lower the TTL to <code class="font-mono text-sm">60</code> or <code class="font-mono text-sm">300</code> seconds at least 24 hours in advance so cutovers propagate rapidly.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>

            <div class="space-y-3">
                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Why does my CNAME record not appear on the root domain?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        Per DNS RFC standards, a <code class="font-mono text-xs">CNAME</code> cannot coexist with other records (like <code class="font-mono text-xs">NS</code> or <code class="font-mono text-xs">MX</code>) at the zone apex (root domain). Modern DNS providers work around this using proprietary <code class="font-mono text-xs">ALIAS</code> or <code class="font-mono text-xs">ANAME</code> flattening that returns <code class="font-mono text-xs">A</code>/<code class="font-mono text-xs">AAAA</code> records to clients.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>How do MX priority numbers work?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        Lower priority numbers indicate higher preference. For example, an MX record with priority <code class="font-mono text-xs">10</code> is tried before a backup server with priority <code class="font-mono text-xs">20</code>.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>What is a good TTL value for production domains?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        For stable records, <code class="font-mono text-xs">3600</code> seconds (1 hour) to <code class="font-mono text-xs">14400</code> seconds (4 hours) balances fast failover with low DNS query overhead. Use <code class="font-mono text-xs">300</code> seconds (5 minutes) if you rely on automated DNS-based failover.
                    </p>
                </details>
            </div>
        </section>
    </article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('dns-form');
    const domainInput = document.getElementById('dns-domain');
    const typeSelect = document.getElementById('dns-type');
    const submitBtn = document.getElementById('dns-submit');
    const spinner = document.getElementById('dns-spinner');
    const btnText = document.getElementById('dns-btn-text');
    const errorBox = document.getElementById('dns-error');
    const resultsSection = document.getElementById('dns-results');
    const resultDomainEl = document.getElementById('dns-result-domain');
    const resultCountEl = document.getElementById('dns-result-count');
    const tableBody = document.getElementById('dns-table-body');
    const emptyBox = document.getElementById('dns-empty');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const BADGE_CLASSES = {
        A: 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/70',
        AAAA: 'bg-teal-50 text-teal-700 border-teal-200 dark:bg-teal-950/60 dark:text-teal-300 dark:border-teal-800/70',
        CNAME: 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800/70',
        MX: 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800/70',
        TXT: 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/70',
        NS: 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800/70'
    };

    function setLoading(loading) {
        submitBtn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        btnText.textContent = loading ? 'Looking up...' : 'Lookup DNS';
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
        resultsSection.classList.add('hidden');
    }

    function renderRecords(data) {
        errorBox.classList.add('hidden');
        resultDomainEl.textContent = data.domain;
        resultCountEl.textContent = `${data.count} record${data.count === 1 ? '' : 's'}`;
        tableBody.innerHTML = '';

        const records = Array.isArray(data.records) ? data.records : [];
        emptyBox.classList.toggle('hidden', records.length > 0);

        records.forEach(record => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors';

            // Type badge
            const tdType = document.createElement('td');
            tdType.className = 'px-5 py-3.5 whitespace-nowrap';
            const badge = document.createElement('span');
            badge.className = `inline-flex items-center rounded-md border px-2 py-0.5 font-mono text-xs font-semibold ${BADGE_CLASSES[record.type] || 'bg-slate-100 text-slate-700 border-slate-200'}`;
            badge.textContent = record.type;
            tdType.appendChild(badge);

            // Host
            const tdHost = document.createElement('td');
            tdHost.className = 'px-5 py-3.5 font-mono text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap';
            tdHost.textContent = record.host;

            // Value
            const tdValue = document.createElement('td');
            tdValue.className = 'px-5 py-3.5 font-mono text-xs sm:text-sm text-slate-900 dark:text-white break-all max-w-md';
            tdValue.textContent = record.value;

            // Priority
            const tdPriority = document.createElement('td');
            tdPriority.className = 'px-5 py-3.5 font-mono text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap';
            tdPriority.textContent = String(record.priority);

            // TTL
            const tdTtl = document.createElement('td');
            tdTtl.className = 'px-5 py-3.5 font-mono text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap';
            tdTtl.textContent = `${record.ttl}s`;

            // Copy button
            const tdAction = document.createElement('td');
            tdAction.className = 'px-5 py-3.5 text-right whitespace-nowrap';
            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-2.5 py-1 text-xs font-medium text-slate-700 dark:text-slate-200 hover:border-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors';
            copyBtn.textContent = 'Copy';
            copyBtn.addEventListener('click', async function () {
                try {
                    await navigator.clipboard.writeText(record.value);
                } catch (_) {
                    const ta = document.createElement('textarea');
                    ta.value = record.value;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                }
                copyBtn.textContent = 'Copied!';
                setTimeout(() => { copyBtn.textContent = 'Copy'; }, 1500);
            });
            tdAction.appendChild(copyBtn);

            tr.append(tdType, tdHost, tdValue, tdPriority, tdTtl, tdAction);
            tableBody.appendChild(tr);
        });

        resultsSection.classList.remove('hidden');
    }

    async function runLookup(domain, type) {
        setLoading(true);
        errorBox.classList.add('hidden');

        try {
            const response = await fetch('/api/dns-lookup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ domain, type })
            });

            const payload = await response.json();

            if (!response.ok) {
                const msg = payload?.errors?.domain?.[0] || payload?.message || 'Unable to resolve DNS records.';
                showError(msg);
                return;
            }

            renderRecords(payload);
        } catch (_) {
            showError('Network error while querying DNS records. Please try again.');
        } finally {
            setLoading(false);
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const domain = domainInput.value.trim();
        if (!domain) {
            showError('Please enter a domain name (e.g. example.com).');
            return;
        }
        runLookup(domain, typeSelect.value);
    });

    document.querySelectorAll('.dns-example').forEach(btn => {
        btn.addEventListener('click', function () {
            domainInput.value = btn.dataset.domain;
            runLookup(btn.dataset.domain, typeSelect.value);
        });
    });
});
</script>
@endpush
