@php
    /** @var \App\Models\Creative $creative */
    $creative = $getRecord();
    $media = $creative->getFirstMedia('media');
    $format = $media !== null ? 'image' : $creative->media_type;
    $initial = mb_strtoupper(mb_substr($creative->advertiser, 0, 1));
@endphp

<div class="-mx-4 -mt-4 flex flex-col text-sm">
    <div class="space-y-0.5 px-4 pt-4 text-gray-600 dark:text-gray-400">
        <p class="flex items-center gap-1.5 font-semibold text-gray-950 dark:text-white">
            <span @class(['size-2 rounded-full', 'bg-success-500' => $creative->is_active, 'bg-gray-400' => ! $creative->is_active])></span>
            {{ $creative->is_active ? __('creatives.active') : __('creatives.inactive') }}
        </p>
        @if ($creative->started_at)
            <p>{{ __('creatives.started_at', ['date' => $creative->started_at->translatedFormat('d \d\e M \d\e Y')]) }}</p>
        @endif
        @if (filled($creative->platforms))
            <p>{{ __('creatives.platforms_line', ['list' => collect($creative->platforms)->map(fn ($platform) => __('creatives.platforms.'.$platform))->implode(', ')]) }}</p>
        @endif
        @if ($creative->external_id)
            <p class="truncate">{{ __('creatives.library_id', ['id' => $creative->external_id]) }}</p>
        @endif
    </div>

    <div class="mx-4 mt-3 flex items-center gap-2 border-t border-gray-200 pt-3 dark:border-white/10">
        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary-600 font-semibold text-white">{{ $initial }}</span>
        <div class="min-w-0">
            <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $creative->advertiser }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('creatives.sponsored') }}</p>
        </div>
    </div>

    @if (filled($creative->body))
        <p class="mt-3 whitespace-pre-line px-4 text-gray-800 dark:text-gray-200">{{ \Illuminate\Support\Str::limit($creative->body, 280) }}</p>
    @endif

    <div class="mt-3 flex aspect-video items-center justify-center bg-primary-100 text-primary-700 dark:bg-primary-500/10 dark:text-primary-300">
        @if ($media !== null)
            <img src="{{ \App\Support\MediaUrl::for($media, inline: true) }}" alt="{{ $creative->headline ?? $creative->advertiser }}" class="size-full object-cover" loading="lazy">
        @else
            <span class="font-medium">{{ $format ? __('creatives.media_types.'.$format) : __('creatives.no_media') }}</span>
        @endif
    </div>

    @if ($creative->linkDomain() || $creative->headline || $creative->cta)
        <div class="flex items-center justify-between gap-3 bg-gray-50 px-4 py-2.5 dark:bg-white/5">
            <div class="min-w-0">
                @if ($creative->linkDomain())
                    <p class="truncate text-xs tracking-wide text-gray-500 dark:text-gray-400">{{ $creative->linkDomain() }}</p>
                @endif
                @if ($creative->headline)
                    <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $creative->headline }}</p>
                @endif
            </div>
            @if ($creative->cta)
                <span class="shrink-0 rounded-md bg-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-800 dark:bg-white/10 dark:text-gray-100">{{ $creative->cta }}</span>
            @endif
        </div>
    @endif

    @if ($creative->details_url)
        <a href="{{ $creative->details_url }}" target="_blank" rel="noopener noreferrer nofollow" class="border-b border-gray-200 px-4 py-2.5 font-medium text-primary-600 hover:underline dark:border-white/10 dark:text-primary-400">
            {{ __('creatives.details') }}
        </a>
    @endif

    <div class="flex flex-wrap gap-1 px-4 pt-3">
        <x-filament::badge size="sm" :color="$creative->owner->color()">{{ $creative->owner->label() }}</x-filament::badge>
        @if ($creative->hook)
            <x-filament::badge size="sm" color="gray">{{ __('creatives.hook_badge', ['hook' => $creative->hook]) }}</x-filament::badge>
        @endif
        @if ($creative->angle)
            <x-filament::badge size="sm" color="gray">{{ __('creatives.angle_badge', ['angle' => $creative->angle]) }}</x-filament::badge>
        @endif
        @foreach ($creative->tags ?? [] as $tag)
            <x-filament::badge size="sm" color="gray">{{ $tag }}</x-filament::badge>
        @endforeach
        @if ($creative->result)
            <x-filament::badge size="sm" :color="$creative->result->color()">{{ $creative->result->label() }}</x-filament::badge>
        @endif
        @if ($creative->is_reference)
            <x-filament::badge size="sm" color="success" icon="heroicon-m-star">{{ __('creatives.reference') }}</x-filament::badge>
        @endif
        @if ($creative->context_id !== $this->context()->id)
            <x-filament::badge size="sm" color="info">{{ __('creatives.linked_from', ['name' => $creative->context->name]) }}</x-filament::badge>
        @endif
    </div>

    @if ($creative->isDiscarded())
        <p class="px-4 pt-2 text-xs text-gray-500 dark:text-gray-400">
            {{ __('creatives.discarded_at', ['date' => $creative->discarded_at->translatedFormat('d/m/Y')]) }}@if ($creative->discard_reason) · {{ $creative->discard_reason }}@endif
        </p>
    @endif
</div>
