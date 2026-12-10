<div class="space-y-3">
    @if ($creatives->isEmpty())
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('contexts.creatives_summary.empty') }}</p>
    @else
        <div class="overflow-x-auto rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10">
            <table class="w-full divide-y divide-gray-200 text-start text-sm dark:divide-white/5">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.hook') }}</th>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.angle') }}</th>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.platforms') }}</th>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.owner') }}</th>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.result') }}</th>
                        <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.source') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                    @foreach ($creatives as $creative)
                        <tr>
                            <td class="px-3 py-2 font-medium text-gray-950 dark:text-white">{{ $creative->hook ?? \Illuminate\Support\Str::limit($creative->headline ?? $creative->body ?? $creative->advertiser, 60) }}</td>
                            <td class="px-3 py-2 text-gray-700 dark:text-gray-300">{{ $creative->angle ?? '—' }}</td>
                            <td class="px-3 py-2 text-gray-700 dark:text-gray-300">{{ collect($creative->platforms ?? [])->map(fn ($platform) => __('creatives.platforms.'.$platform))->implode(', ') ?: '—' }}</td>
                            <td class="px-3 py-2"><x-filament::badge size="sm" :color="$creative->owner->color()">{{ $creative->owner->label() }}</x-filament::badge></td>
                            <td class="px-3 py-2">
                                @if ($creative->result)
                                    <x-filament::badge size="sm" :color="$creative->result->color()">{{ $creative->result->label() }}</x-filament::badge>
                                @elseif ($creative->is_active && $creative->started_at)
                                    <x-filament::badge size="sm" color="warning">{{ trans_choice('creatives.active_for', (int) $creative->started_at->diffInDays(now()), ['days' => (int) $creative->started_at->diffInDays(now())]) }}</x-filament::badge>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-2 text-gray-500 dark:text-gray-400">{{ $creative->source->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <x-filament::button tag="a" :href="$url" color="gray" icon="heroicon-o-megaphone" size="sm">
        {{ __('contexts.creatives_summary.open') }}
    </x-filament::button>
</div>
