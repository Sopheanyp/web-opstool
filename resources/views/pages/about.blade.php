@extends('layouts.app')

@section('title', 'About Us — OpsTools Diagnostics')
@section('meta_description', 'Learn about OpsTools Diagnostics, our mission to provide fast, privacy-respecting web, server, and security utilities for developers and sysadmins.')

@section('content')
    <article class="max-w-3xl mx-auto py-6 prose-slate">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">About OpsTools Diagnostics</h1>
        <p class="mt-4 text-slate-600 dark:text-slate-300 leading-relaxed">
            OpsTools Diagnostics (<a href="https://opstools.site" class="text-indigo-600 dark:text-indigo-400 hover:underline">opstools.site</a>) is a free, lightweight suite of web, server, and security utilities built for software engineers, DevOps practitioners, and system administrators.
        </p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Fast &amp; Focused</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Every tool is designed to return actionable diagnostic output in milliseconds without requiring an account or cluttered dashboards.
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Security-First Architecture</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Server-side lookups enforce strict input validation, rate limiting, and SSRF protections. Client-side tools such as password generation run strictly in your browser.
                </p>
            </div>
        </div>

        <p class="mt-8 text-sm text-slate-600 dark:text-slate-400">
            Have feedback or partnership inquiries? Reach out via our
            <a href="{{ route('pages.contact') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Contact Us</a>
            page or email <a href="mailto:admin@opstools.site" class="text-indigo-600 dark:text-indigo-400 hover:underline">admin@opstools.site</a>.
        </p>
    </article>
@endsection
