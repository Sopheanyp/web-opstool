@extends('layouts.app')

@section('title', 'Terms of Service — OpsTools Diagnostics')
@section('meta_description', 'Terms of Service and acceptable use policy for OpsTools Diagnostics.')

@section('content')
    <article class="max-w-3xl mx-auto py-6 space-y-6 text-slate-600 dark:text-slate-300 leading-relaxed">
        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Terms of Service</h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Last updated: {{ date('F j, Y') }}</p>
        </header>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">1. Acceptance of Terms</h2>
            <p>
                By accessing or using OpsTools Diagnostics, you agree to be bound by these Terms of Service. If you do not agree, please discontinue use of the service.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">2. Acceptable Use</h2>
            <p>
                Our diagnostic tools are intended for legitimate troubleshooting, configuration, and security auditing of domains and servers you own or are authorized to inspect. You must not use this service for automated abuse, denial-of-service attacks, or bypassing rate limits.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">3. Disclaimer of Warranties</h2>
            <p>
                All tools and generated configurations are provided on an "as is" and "as available" basis without warranties of any kind. Always review generated server configurations (such as Nginx or Cron rules) before deploying them to production environments.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">4. Limitation of Liability</h2>
            <p>
                In no event shall OpsTools Diagnostics (opstools.site) be liable for any indirect, incidental, or consequential damages arising from the use or inability to use our tools.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white">5. Contact</h2>
            <p>
                Questions regarding these Terms of Service may be sent via our
                <a href="{{ route('pages.contact') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Contact Us</a>
                page or to <a href="mailto:admin@opstools.site" class="text-indigo-600 dark:text-indigo-400 hover:underline">admin@opstools.site</a>.
            </p>
        </section>
    </article>
@endsection
