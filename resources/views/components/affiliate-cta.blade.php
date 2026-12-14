@props([
    'tool' => 'ssl',
])

@php
    $serviceKeyMap = [
        'ssl' => 'ssl',
        'dns' => 'dns',
        'headers' => 'security_headers',
        'password' => 'password',
        'server_config' => 'nginx_cron',
    ];
    $serviceKey = $serviceKeyMap[$tool] ?? $tool;
    $affiliate = config("monetization.affiliates.{$tool}");
    $affiliateUrl = trim((string) config("services.affiliates.{$serviceKey}", ''));
@endphp

@if(config('app.show_affiliates') && is_array($affiliate) && $affiliateUrl !== '' && $affiliateUrl !== '#')
    <aside aria-label="Recommended Partner" class="rounded-2xl border border-indigo-200/70 dark:border-indigo-900/60 bg-gradient-to-br from-white via-slate-50 to-indigo-50/50 dark:from-slate-900 dark:via-slate-900/90 dark:to-indigo-950/30 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
                @if(!empty($affiliate['badge']))
                    <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-950/80 border border-indigo-200/80 dark:border-indigo-800/70 px-2.5 py-0.5 text-xs font-mono font-medium text-indigo-700 dark:text-indigo-300">
                        {{ $affiliate['badge'] }}
                    </span>
                @endif

                <h3 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white">
                    {{ $affiliate['title'] ?? '' }}
                </h3>

                @if(!empty($affiliate['description']))
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl">
                        {{ $affiliate['description'] }}
                    </p>
                @endif
            </div>

            <div class="shrink-0">
                <a href="{{ $affiliateUrl }}"
                   target="_blank"
                   rel="nofollow sponsored noopener"
                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <span>{{ $affiliate['cta_text'] ?? 'Learn More' }}</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>
            </div>
        </div>
    </aside>
@endif
