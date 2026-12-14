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
                TLS / X.509 Inspector
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                Port 443 &middot; SSRF Protected
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            SSL Certificate &amp; <span class="text-indigo-600 dark:text-indigo-400">Expiration Checker</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Inspect any public domain's live SSL/TLS certificate chain, issuer, Subject Alternative Names (SANs), signature algorithm, and exact days until expiration.
        </p>
    </section>

    {{-- Lookup Form Card --}}
    <section aria-labelledby="ssl-form-heading" class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
        <h2 id="ssl-form-heading" class="sr-only">Check SSL Certificate</h2>

        <form id="ssl-form" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <label for="ssl-domain" class="sr-only">Domain Name or URL</label>
                <input id="ssl-domain"
                       name="domain"
                       type="text"
                       required
                       autocomplete="off"
                       spellcheck="false"
                       placeholder="example.com"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-950 px-4 py-3 font-mono text-sm sm:text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
            </div>

            <button id="ssl-submit"
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed transition-colors shrink-0">
                <svg id="ssl-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span id="ssl-btn-text">Check SSL</span>
            </button>
        </form>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
            <span>Quick examples:</span>
            <button type="button" data-domain="google.com" class="ssl-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">google.com</button>
            <span>&middot;</span>
            <button type="button" data-domain="github.com" class="ssl-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">github.com</button>
            <span>&middot;</span>
            <button type="button" data-domain="expired.badssl.com" class="ssl-example font-mono text-indigo-600 dark:text-indigo-400 hover:underline">expired.badssl.com</button>
        </div>

        {{-- Error Alert --}}
        <div id="ssl-error"
             role="alert"
             class="hidden mt-5 rounded-xl border border-rose-200 dark:border-rose-900/70 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-700 dark:text-rose-300">
        </div>
    </section>

    {{-- Results Container --}}
    <section id="ssl-results" aria-live="polite" class="hidden mt-6 space-y-6">
        {{-- Color-Coded Status Banner --}}
        <div id="ssl-status-banner" class="rounded-2xl border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <span id="ssl-status-icon" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"></span>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h3 id="ssl-status-title" class="text-base sm:text-lg font-bold"></h3>
                        <span id="ssl-status-badge" class="rounded-md px-2.5 py-0.5 font-mono text-xs font-semibold uppercase"></span>
                    </div>
                    <p id="ssl-status-subtitle" class="text-sm mt-0.5"></p>
                </div>
            </div>

            <div class="text-left sm:text-right shrink-0">
                <span class="text-xs uppercase tracking-wider opacity-75">Days Remaining</span>
                <p id="ssl-days-remaining" class="font-mono text-2xl font-bold"></p>
            </div>
        </div>

        {{-- Certificate Details Grid --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-6 shadow-sm">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-4">
                X.509 Certificate Details
            </h3>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Domain Inspected</dt>
                    <dd id="res-domain" class="mt-1 font-mono text-sm font-semibold text-slate-900 dark:text-white break-all"></dd>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Subject Common Name (CN)</dt>
                    <dd id="res-subject-cn" class="mt-1 font-mono text-sm font-semibold text-slate-900 dark:text-white break-all"></dd>
                </div>

                <div class="md:col-span-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Issuer</dt>
                    <dd id="res-issuer" class="mt-1 font-mono text-sm font-semibold text-slate-900 dark:text-white break-words"></dd>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Valid From</dt>
                    <dd id="res-valid-from" class="mt-1 font-mono text-sm text-slate-900 dark:text-slate-200"></dd>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Valid To (Expires)</dt>
                    <dd id="res-valid-to" class="mt-1 font-mono text-sm text-slate-900 dark:text-slate-200"></dd>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Signature Algorithm</dt>
                    <dd id="res-sig-alg" class="mt-1 font-mono text-sm text-slate-900 dark:text-slate-200"></dd>
                </div>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Serial Number</dt>
                    <dd id="res-serial" class="mt-1 font-mono text-xs sm:text-sm text-slate-900 dark:text-slate-200 break-all"></dd>
                </div>

                <div class="md:col-span-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 p-4">
                    <dt class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">Subject Alternative Names (SANs)</dt>
                    <dd id="res-sans" class="flex flex-wrap gap-2"></dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Monetization: Affiliate CTA --}}
    @if(config('app.show_affiliates') && filled(config('services.affiliates.ssl')) && config('services.affiliates.ssl') !== '#')
        <div class="mt-8">
            <x-affiliate-cta tool="ssl" />
        </div>
    @endif

    {{-- Internal Links to DNS Lookup & Security Headers --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('tools.dns') }}"
           class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex items-center justify-between gap-4 hover:border-indigo-500/60 transition-colors">
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    Inspect DNS Records
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                    Verify A, AAAA, CNAME, and CAA records for your domain with our DNS Lookup Tool.
                </p>
            </div>
            <span class="text-indigo-600 dark:text-indigo-400 font-semibold group-hover:translate-x-1 transition-transform">&rarr;</span>
        </a>

        <a href="{{ route('tools.headers') }}"
           class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/50 p-5 flex items-center justify-between gap-4 hover:border-indigo-500/60 transition-colors">
            <div>
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    Audit HTTP Security Headers
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                    Check if HSTS, Content-Security-Policy, and X-Frame-Options are configured alongside HTTPS.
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
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">How SSL/TLS Certificates Work</h2>
            <p>
                SSL (Secure Sockets Layer) and its modern successor <strong>TLS (Transport Layer Security)</strong> encrypt traffic between a visitor's browser and your web server, preventing eavesdropping and man-in-the-middle tampering. When a client connects to port <code class="font-mono text-sm text-indigo-600 dark:text-indigo-400">443</code>, the server presents an X.509 digital certificate signed by a trusted Certificate Authority (CA) such as Let's Encrypt, DigiCert, or Sectigo.
            </p>
            <p>
                During the TLS handshake, the browser verifies three critical properties: the certificate has not passed its <code class="font-mono text-sm">Valid To</code> expiration timestamp, the requested hostname matches the certificate's <strong>Subject Alternative Names (SANs)</strong>, and the cryptographic signature chains back to a trusted root store. Once verified, both parties negotiate an ephemeral session key for fast symmetric encryption.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Common SSL Errors &amp; Expiration Risks</h2>
            <p>
                An expired SSL certificate triggers full-screen browser warnings (<code class="font-mono text-sm">NET::ERR_CERT_DATE_INVALID</code>) that immediately block users and break API integrations, webhooks, and mobile apps. Even with automated renewal tools like Certbot or ACME clients, renewals can silently fail due to DNS changes, firewall rules blocking HTTP-01 challenges, or a web server not reloading after the certificate file is updated on disk.
            </p>
            <p>
                Another frequent issue is a <strong>hostname mismatch</strong>, where a certificate covers <code class="font-mono text-sm">example.com</code> but omits <code class="font-mono text-sm">www.example.com</code> or a staging subdomain in its SAN list. Checking your live certificate after every deployment or DNS migration ensures visitors always see a valid, trusted padlock.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Frequently Asked Questions</h2>

            <div class="space-y-3">
                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>How do I check when my SSL certificate expires?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        Enter your domain name above and click <strong>Check SSL</strong>. OpsTools connects directly to port <code class="font-mono text-xs">443</code>, reads the live X.509 certificate, and displays the exact <code class="font-mono text-xs">Valid From</code>, <code class="font-mono text-xs">Valid To</code>, and remaining days before expiration—flagging certificates under 30 days as <em>Expiring Soon</em>.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>What causes an incomplete SSL certificate chain?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        An incomplete chain occurs when a web server serves only the leaf domain certificate without bundling the intermediate Certificate Authority (CA) certificates. While some desktop browsers cache intermediates, mobile clients, <code class="font-mono text-xs">curl</code>, and API consumers will reject the connection until the full chain is configured.
                    </p>
                </details>

                <details class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 p-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-base font-semibold text-slate-900 dark:text-white">
                        <span>Does this SSL check store my domain data?</span>
                        <span class="text-slate-400 transition-transform group-open:rotate-180">&#9662;</span>
                    </summary>
                    <p class="mt-2.5 text-sm">
                        No. Lookups are executed on demand against the public TLS endpoint and returned directly to your browser without persisting submitted domain names or certificate results to a database.
                    </p>
                </details>
            </div>
        </section>
    </article>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('ssl-form');
    const domainInput = document.getElementById('ssl-domain');
    const submitBtn = document.getElementById('ssl-submit');
    const spinner = document.getElementById('ssl-spinner');
    const btnText = document.getElementById('ssl-btn-text');
    const errorBox = document.getElementById('ssl-error');
    const resultsSection = document.getElementById('ssl-results');

    const statusBanner = document.getElementById('ssl-status-banner');
    const statusIcon = document.getElementById('ssl-status-icon');
    const statusTitle = document.getElementById('ssl-status-title');
    const statusBadge = document.getElementById('ssl-status-badge');
    const statusSubtitle = document.getElementById('ssl-status-subtitle');
    const daysRemainingEl = document.getElementById('ssl-days-remaining');

    const resDomain = document.getElementById('res-domain');
    const resSubjectCn = document.getElementById('res-subject-cn');
    const resIssuer = document.getElementById('res-issuer');
    const resValidFrom = document.getElementById('res-valid-from');
    const resValidTo = document.getElementById('res-valid-to');
    const resSigAlg = document.getElementById('res-sig-alg');
    const resSerial = document.getElementById('res-serial');
    const resSans = document.getElementById('res-sans');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function setLoading(loading) {
        submitBtn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        btnText.textContent = loading ? 'Checking...' : 'Check SSL';
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');
        resultsSection.classList.add('hidden');
    }

    function renderStatusBanner(data) {
        const themes = {
            valid: {
                banner: 'border-emerald-200 dark:border-emerald-900/70 bg-emerald-50/90 dark:bg-emerald-950/40 text-emerald-900 dark:text-emerald-100',
                iconWrap: 'bg-emerald-600 text-white',
                badge: 'bg-emerald-100 dark:bg-emerald-900/70 text-emerald-800 dark:text-emerald-200',
                badgeText: 'Valid',
                title: 'SSL Certificate is Valid',
                subtitle: `Active and within validity period for ${data.domain}.`,
                svg: '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>'
            },
            expiring_soon: {
                banner: 'border-amber-200 dark:border-amber-900/70 bg-amber-50/90 dark:bg-amber-950/40 text-amber-900 dark:text-amber-100',
                iconWrap: 'bg-amber-500 text-white',
                badge: 'bg-amber-100 dark:bg-amber-900/70 text-amber-800 dark:text-amber-200',
                badgeText: 'Expiring Soon',
                title: 'SSL Certificate Expires Soon',
                subtitle: `Renew this certificate soon — fewer than 30 days remaining for ${data.domain}.`,
                svg: '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>'
            },
            expired: {
                banner: 'border-rose-200 dark:border-rose-900/70 bg-rose-50/90 dark:bg-rose-950/40 text-rose-900 dark:text-rose-100',
                iconWrap: 'bg-rose-600 text-white',
                badge: 'bg-rose-100 dark:bg-rose-900/70 text-rose-800 dark:text-rose-200',
                badgeText: 'Expired',
                title: 'SSL Certificate Has Expired',
                subtitle: `This certificate is no longer valid and will trigger browser security warnings.`,
                svg: '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>'
            }
        };

        const t = themes[data.status] || themes.expired;
        statusBanner.className = `rounded-2xl border p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 ${t.banner}`;
        statusIcon.className = `inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ${t.iconWrap}`;
        statusIcon.innerHTML = t.svg;
        statusBadge.className = `rounded-md px-2.5 py-0.5 font-mono text-xs font-semibold uppercase ${t.badge}`;
        statusBadge.textContent = t.badgeText;
        statusTitle.textContent = t.title;
        statusSubtitle.textContent = t.subtitle;
        daysRemainingEl.textContent = data.days_remaining < 0 ? `${data.days_remaining}d` : `${data.days_remaining} days`;
    }

    function renderResults(data) {
        errorBox.classList.add('hidden');
        renderStatusBanner(data);

        resDomain.textContent = data.domain;
        resSubjectCn.textContent = data.subject_cn;
        resIssuer.textContent = data.issuer;
        resValidFrom.textContent = data.valid_from;
        resValidTo.textContent = data.valid_to;
        resSigAlg.textContent = data.signature_algorithm;
        resSerial.textContent = data.serial_number;

        resSans.innerHTML = '';
        if (Array.isArray(data.sans) && data.sans.length > 0) {
            data.sans.forEach(san => {
                const badge = document.createElement('span');
                badge.className = 'inline-flex items-center rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-2.5 py-1 font-mono text-xs text-slate-700 dark:text-slate-300';
                badge.textContent = san;
                resSans.appendChild(badge);
            });
        } else {
            const empty = document.createElement('span');
            empty.className = 'text-xs text-slate-400';
            empty.textContent = 'No SAN entries found.';
            resSans.appendChild(empty);
        }

        resultsSection.classList.remove('hidden');
    }

    async function runCheck(domain) {
        setLoading(true);
        errorBox.classList.add('hidden');

        try {
            const response = await fetch('/api/ssl-checker', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ domain })
            });

            const payload = await response.json();

            if (!response.ok) {
                const msg = payload?.errors?.domain?.[0] || payload?.message || 'Unable to inspect SSL certificate.';
                showError(msg);
                return;
            }

            renderResults(payload);
        } catch (_) {
            showError('Network error while checking SSL certificate. Please try again.');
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
        runCheck(domain);
    });

    document.querySelectorAll('.ssl-example').forEach(btn => {
        btn.addEventListener('click', function () {
            domainInput.value = btn.dataset.domain;
            runCheck(btn.dataset.domain);
        });
    });
});
</script>
@endpush
