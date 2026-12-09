@extends('layouts.app')

@section('title', 'Contact Us — OpsTools Diagnostics')
@section('meta_description', 'Get in touch with the OpsTools Diagnostics team for bug reports, feature requests, or compliance inquiries.')

@section('content')
    <section class="max-w-2xl mx-auto py-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Contact Us</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-300">
            Have a question, bug report, or tool suggestion? Send us a message below or email us directly at
            <a href="mailto:admin@opstools.site" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">admin@opstools.site</a>.
        </p>

        @if (session('contact_success'))
            <div class="mt-6 rounded-xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50 dark:bg-emerald-950/40 p-4 text-sm text-emerald-800 dark:text-emerald-200" role="status">
                {{ session('contact_success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-rose-200 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 p-4 text-sm text-rose-800 dark:text-rose-200" role="alert">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="mt-1.5 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pages.contact.submit') }}" method="POST" class="mt-6 space-y-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 shadow-sm">
            @csrf

            <div>
                <label for="contact-name" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Name</label>
                <input id="contact-name" name="name" type="text" required maxlength="100"
                       value="{{ old('name') }}"
                       placeholder="Jane Doe"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact-email" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Email</label>
                <input id="contact-email" name="email" type="email" required maxlength="150"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                @error('email')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact-subject" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Subject</label>
                <input id="contact-subject" name="subject" type="text" required maxlength="150"
                       value="{{ old('subject') }}"
                       placeholder="Bug report / Feature request"
                       class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                @error('subject')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact-message" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Message</label>
                <textarea id="contact-message" name="message" rows="5" required maxlength="2000"
                          placeholder="How can we help?"
                          class="mt-1.5 w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                Send Message
            </button>
        </form>
    </section>
@endsection
