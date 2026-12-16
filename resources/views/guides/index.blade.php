@extends('layouts.app')

@section('title', $title)
@section('meta_description', $metaDescription)

@section('schema')
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('content')
    <section class="mb-10">
        <div class="flex flex-wrap items-center gap-2.5 mb-3">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-200 dark:border-indigo-900/70 bg-indigo-50 dark:bg-indigo-950/50 px-3 py-1 text-xs font-mono font-medium text-indigo-700 dark:text-indigo-300">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                OpsTools Documentation
            </span>
            <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                SysAdmin &amp; DevOps Guides
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
            Technical <span class="text-indigo-600 dark:text-indigo-400">Guides &amp; Cheatsheets</span>
        </h1>
        <p class="mt-3 max-w-3xl text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Practical, production-tested playbooks for inspecting SSL/TLS certificates, debugging DNS propagation, hardening HTTP security headers, and writing reliable Linux crontab schedules.
        </p>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($guides as $guide)
            <article class="group flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 shadow-sm hover:border-indigo-500/60 transition-colors">
                <div>
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/80 border border-indigo-200/80 dark:border-indigo-800/70 px-2.5 py-0.5 font-mono font-medium text-indigo-700 dark:text-indigo-300">
                            {{ $guide['category'] }}
                        </span>
                        <span class="font-mono text-slate-500 dark:text-slate-400">{{ $guide['reading_time'] }}</span>
                    </div>

                    <h2 class="mt-4 text-xl font-bold tracking-tight text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                        <a href="{{ route('guides.show', $guide['slug']) }}">
                            {{ $guide['title'] }}
                        </a>
                    </h2>

                    <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        {{ $guide['summary'] }}
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-4">
                    <a href="{{ route('guides.show', $guide['slug']) }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                        <span>Read Guide</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <a href="{{ route($guide['tool_route']) }}"
                       class="text-xs font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors">
                        Open {{ $guide['tool_name'] }}
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
