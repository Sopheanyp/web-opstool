@extends('layouts.app')

@section('title', 'Privacy Policy — OpsTools Diagnostics')
@section('meta_description', 'Privacy Policy for OpsTools Diagnostics, including data handling, server logs, cookies, and Google AdSense disclosures.')

@section('content')
    <article class="max-w-3xl mx-auto py-6 space-y-6 text-slate-600 dark:text-slate-300 leading-relaxed">
        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Privacy Policy</h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Last updated: {{ date('F j, Y') }}</p>
        </header>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">1. Information We Process</h2>
            <p>
                When you run a server-side diagnostic (such as SSL Checker, DNS Lookup, or Security Headers), we process the domain name or public URL you submit solely to perform the requested network lookup. We do not sell or share submitted targets with third parties.
            </p>
            <p>
                Client-side tools (such as the Password Generator and Nginx/Cron Generator) execute locally in your browser. Generated passwords and configurations are never transmitted to our servers.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">2. Log Files &amp; Rate Limiting</h2>
            <p>
                Like most web services, our servers temporarily process IP addresses and request metadata in standard access logs and in-memory rate limiters to prevent abuse, mitigate automated scraping, and maintain service reliability.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">3. Cookies &amp; Google AdSense</h2>
            <p>
                We use local browser storage solely to remember your light/dark theme preference. In addition, third-party vendors, including Google, may use cookies to serve ads based on a user's prior visits to this website or other websites.
            </p>
            <p>
                Google's use of advertising cookies enables it and its partners to serve ads to users based on their visit to this site and/or other sites on the Internet. Users may opt out of personalized advertising by visiting
                <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 hover:underline">Google Ads Settings</a>.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">4. Affiliate Disclosure</h2>
            <p>
                OpsTools participates in affiliate marketing programs and may earn a commission from qualifying purchases made through links on this site at no additional cost to you.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">5. Contact</h2>
            <p>
                If you have questions about this Privacy Policy, please contact us via our
                <a href="{{ route('pages.contact') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Contact Us</a>
                page or by email at
                <a href="mailto:admin@opstools.site" class="text-indigo-600 dark:text-indigo-400 hover:underline">admin@opstools.site</a>.
            </p>
        </section>
    </article>
@endsection
