@extends('layouts.app')

@section('title', $title)
@section('meta_description', $metaDescription)

@section('schema')
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-mono text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Guides</a>
            <span aria-hidden="true">/</span>
            <span class="text-slate-700 dark:text-slate-200 truncate">{{ $guide['title'] }}</span>
        </nav>

        {{-- Guide Header --}}
        <header class="mb-8">
            <div class="flex flex-wrap items-center gap-2.5 mb-3">
                <span class="inline-flex items-center rounded-full border border-indigo-200 dark:border-indigo-900/70 bg-indigo-50 dark:bg-indigo-950/50 px-3 py-1 text-xs font-mono font-medium text-indigo-700 dark:text-indigo-300">
                    {{ $guide['category'] }}
                </span>
                <span class="rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-mono text-slate-600 dark:text-slate-300">
                    {{ $guide['reading_time'] }}
                </span>
                <span class="text-xs font-mono text-slate-500 dark:text-slate-400">
                    Updated {{ $guide['updated_at'] }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white leading-tight">
                {{ $guide['title'] }}
            </h1>
            <p class="mt-3 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                {{ $guide['summary'] }}
            </p>
        </header>

        {{-- Top "Try It Now" Callout --}}
        <aside class="mb-8 rounded-2xl border border-indigo-200/80 dark:border-indigo-900/70 bg-gradient-to-br from-indigo-50/80 via-white to-slate-50 dark:from-indigo-950/40 dark:via-slate-900 dark:to-slate-900/80 p-5 sm:p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                        Try It Now &middot; {{ $guide['tool_name'] }}
                    </span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                        {{ $guide['tool_blurb'] }}
                    </p>
                </div>
                <a href="{{ route($guide['tool_route']) }}"
                   class="shrink-0 inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <span>{{ $guide['tool_cta'] }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </aside>

        {{-- Guide Body --}}
        <article class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 sm:p-8 space-y-6 text-slate-600 dark:text-slate-300 leading-relaxed">
            @include('guides.partials.' . $guide['slug'])
        </article>

        {{-- Bottom "Try It Now" Callout --}}
        <aside class="mt-8 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/60 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">
                        Ready to test your setup?
                    </h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        {{ $guide['tool_blurb'] }}
                    </p>
                </div>
                <a href="{{ route($guide['tool_route']) }}"
                   class="shrink-0 inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <span>{{ $guide['tool_cta'] }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </aside>

        {{-- Related Guides --}}
        <section class="mt-10">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">More Technical Guides</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($relatedGuides as $related)
                    <a href="{{ route('guides.show', $related['slug']) }}"
                       class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-4 hover:border-indigo-500/60 transition-colors">
                        <span class="text-[11px] font-mono font-medium text-indigo-600 dark:text-indigo-400">{{ $related['category'] }}</span>
                        <h3 class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ $related['title'] }}
                        </h3>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
