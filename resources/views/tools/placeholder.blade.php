@extends('layouts.app')

@section('title', $title . ' — OpsTools Diagnostics')
@section('meta_description', $description)

@section('content')
    <section class="max-w-3xl mx-auto py-8">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-8 shadow-sm">
            <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/60 px-2.5 py-1 text-xs font-mono font-medium text-indigo-700 dark:text-indigo-300">
                Diagnostic Module
            </span>
            <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                {{ $title }}
            </h1>
            <p class="mt-3 text-slate-600 dark:text-slate-300">
                {{ $description }}
            </p>
            <div class="mt-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 p-4 text-sm text-slate-600 dark:text-slate-400">
                {{ $statusMessage }}
            </div>
            <div class="mt-6">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                    &larr; Back to all tools
                </a>
            </div>
        </div>
    </section>
@endsection
