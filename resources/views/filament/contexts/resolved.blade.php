@php
    use App\Enums\ContextEntryKind;
@endphp

<div class="space-y-6 text-sm">
    <div>
        <p class="font-semibold text-gray-950 dark:text-white">{{ __('contexts.resolved.chain') }}</p>
        <p class="mt-1 text-gray-700 dark:text-gray-300">{{ collect($resolved['contexts'])->map(fn ($context) => $context->name.' ('.$context->type->label().')')->implode(' › ') }}</p>
    </div>

    <div>
        <p class="font-semibold text-gray-950 dark:text-white">{{ __('contexts.sections.segmentation') }}</p>
        <div class="mt-2 flex flex-wrap gap-1">
            @forelse ($resolved['segmentation'] as $field => $value)
                <x-filament::badge color="gray">
                    {{ __('contexts.fields.segmentation.'.$field) }}:
                    @if ($field === 'platforms')
                        {{ collect($value)->map(fn ($platform) => __('contexts.platforms.'.$platform))->implode(', ') }}
                    @elseif (in_array($field, ['ticket', 'awareness'], true))
                        {{ __('contexts.'.($field === 'ticket' ? 'tickets' : 'awareness').'.'.$value) }}
                    @else
                        {{ $value }}
                    @endif
                </x-filament::badge>
            @empty
                <span class="text-gray-500 dark:text-gray-400">—</span>
            @endforelse
        </div>
    </div>

    @foreach (ContextEntryKind::cases() as $kind)
        @php($items = $resolved['entries'][$kind->value] ?? [])
        <div>
            <p class="font-semibold text-gray-950 dark:text-white">{{ $kind->label() }} <span class="font-normal text-gray-500 dark:text-gray-400">· {{ count($items) }}</span></p>
            @if ($items !== [])
                <ul class="mt-2 space-y-2">
                    @foreach ($items as $item)
                        <li class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-white/5">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-medium text-gray-950 dark:text-white">{{ $item['entry']->title() }}</span>
                                @if ($item['inherited'])
                                    <x-filament::badge size="sm" color="gray">{{ __('contexts.inherited_short', ['name' => $item['context']->name]) }}</x-filament::badge>
                                @endif
                            </div>
                            @foreach ($kind->fields() as $field => $definition)
                                @continue($field === $kind->titleField() || blank($item['entry']->value($field)))
                                <p class="mt-1 text-gray-600 dark:text-gray-400"><span class="text-gray-500">{{ $kind->fieldLabel($field) }}:</span> {{ $item['entry']->value($field) }}</p>
                            @endforeach
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach

    <div>
        <p class="font-semibold text-gray-950 dark:text-white">{{ __('contexts.resolved.references') }} <span class="font-normal text-gray-500 dark:text-gray-400">· {{ count($resolved['references']) }}</span></p>
    </div>

    <div x-data="{ copied: false }">
        <div class="flex items-center justify-between">
            <p class="font-semibold text-gray-950 dark:text-white">{{ __('contexts.resolved.json') }}</p>
            <x-filament::button
                size="xs"
                color="gray"
                icon="heroicon-o-clipboard-document"
                x-on:click="navigator.clipboard.writeText($refs.json.textContent); copied = true; setTimeout(() => copied = false, 2000)"
            >
                <span x-show="! copied">{{ __('contexts.resolved.copy') }}</span>
                <span x-show="copied" x-cloak>{{ __('contexts.resolved.copied') }}</span>
            </x-filament::button>
        </div>
        <pre x-ref="json" class="mt-2 max-h-96 overflow-auto rounded-lg bg-gray-950 p-3 text-xs text-gray-100">{{ $json }}</pre>
    </div>
</div>
