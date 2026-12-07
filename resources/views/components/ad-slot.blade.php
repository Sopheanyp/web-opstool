@props([
    'type' => 'top_banner',
])

@php
    $enabled = (bool) config('monetization.adsense.enabled', false);
    $clientId = (string) config('monetization.adsense.client_id', '');
    $slotId = (string) config("monetization.adsense.slots.{$type}", '');

    $slotMeta = match ($type) {
        'in_content' => [
            'wrapper' => 'my-6',
            'height' => 'min-h-[100px]',
        ],
        'bottom_banner' => [
            'wrapper' => 'mt-4 mb-8',
            'height' => 'min-h-[120px] sm:min-h-[250px]',
        ],
        default => [
            'wrapper' => 'mt-6',
            'height' => 'min-h-[90px]',
        ],
    };
@endphp

@if($enabled && $clientId !== '' && $slotId !== '')
    <aside aria-label="Advertisement" class="{{ $slotMeta['wrapper'] }} w-full">
        <div class="{{ $slotMeta['height'] }} w-full overflow-hidden rounded-xl border border-slate-200/80 dark:border-slate-800/80 bg-slate-100/50 dark:bg-slate-900/40 flex items-center justify-center">
            <ins class="adsbygoogle block w-full"
                 style="display:block"
                 data-ad-client="{{ $clientId }}"
                 data-ad-slot="{{ $slotId }}"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
        </div>
    </aside>
@endif
