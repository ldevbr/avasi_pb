@php
    $page = $this->page();
    $blocks = $this->blocks();
    $state = $this->state();
    $draft = $this->variant()->draftVersion;
    $selected = $this->selectedBlock();
    $selectedComponent = $selected ? $this->componentOf($selected) : null;
    $address = ($page->site->primaryDomain?->hostname ?? '').$page->publicPath();
@endphp

<div
    class="flex h-dvh flex-col bg-gray-100 dark:bg-gray-950"
    x-data="{
        device: 'desktop',
        stageWidth: 0,
        stageHeight: 0,
        get frameWidth() { return this.device === 'mobile' ? 390 : 1280 },
        get scale() { return this.stageWidth > 0 ? Math.min(1, this.stageWidth / this.frameWidth) : 1 },
        get frameHeight() { return this.stageHeight / this.scale },
        get frameLeft() { return Math.max(0, (this.stageWidth - this.frameWidth * this.scale) / 2) },
        init() {
            const measure = () => {
                this.stageWidth = this.$refs.stage.clientWidth
                this.stageHeight = this.$refs.stage.clientHeight
            }
            measure()
            new ResizeObserver(measure).observe(this.$refs.stage)
        },
        reload(block) {
            const frame = this.$refs.preview
            let scroll = 0
            try { scroll = frame.contentWindow.scrollY } catch (error) {}
            const url = new URL(@js($this->previewUrl()))
            url.searchParams.set('selected', block ?? $wire.selectedBlockId ?? '')
            url.searchParams.set('v', Date.now())
            frame.onload = () => { try { frame.contentWindow.scrollTo(0, scroll) } catch (error) {} }
            frame.src = url.toString()
        },
        highlight(block) {
            this.$refs.preview.contentWindow?.postMessage({ type: 'pb-highlight', block, scroll: true }, window.location.origin)
        },
    }"
    x-on:pb-preview-reload.window="reload($event.detail.block)"
    x-on:pb-preview-select.window="highlight($event.detail.block)"
    x-on:message.window="if ($event.origin === window.location.origin && $event.data?.type === 'pb-select') { $wire.selectBlock($event.data.block) }"
>
    {{-- Top bar --}}
    <header class="flex flex-wrap items-center gap-x-4 gap-y-3 border-b border-gray-200 bg-white px-4 py-3 dark:border-white/10 dark:bg-gray-900">
        <x-filament::button tag="a" :href="$this->backUrl()" color="gray" icon="heroicon-m-arrow-left" size="sm">
            {{ __('editor.back') }}
        </x-filament::button>

        <div class="min-w-0">
            <h1 class="truncate text-base font-semibold text-gray-950 dark:text-white">
                <span class="font-mono">{{ $page->publicPath() }}</span> · {{ $page->title }}
            </h1>
            <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                {{ $page->site->name }} ·
                @if ($draft)
                    {{ __('editor.saved_at', ['time' => $draft->updated_at->diffForHumans()]) }}
                @else
                    {{ __('editor.no_draft') }}
                @endif
            </p>
        </div>

        <x-filament::badge :color="$state->color()">{{ $state->label() }}</x-filament::badge>

        <div class="flex flex-wrap items-center gap-1.5" aria-label="{{ __('editor.variants.label') }}">
            <span class="text-xs text-gray-500">{{ __('editor.variants.label') }}</span>
            @foreach ($this->variants() as $variantOption)
                <a
                    href="{{ $this->variantUrl($variantOption->id) }}"
                    @class([
                        'rounded-md px-2.5 py-1 text-xs font-semibold ring-1',
                        'bg-primary-50 text-primary-700 ring-primary-500 dark:bg-primary-500/10 dark:text-primary-400' => $variantOption->id === $this->variantId,
                        'text-gray-700 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-300 dark:ring-white/10' => $variantOption->id !== $this->variantId,
                    ])
                >{{ $variantOption->key }} · {{ $variantOption->weight }}%@if ($variantOption->draftVersion) •@endif</a>
            @endforeach
            <button type="button" wire:click="addVariant" class="rounded-md px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-950/10 hover:bg-gray-50 dark:text-gray-300 dark:ring-white/10">+ {{ __('editor.variants.add') }}</button>
            <a href="{{ $this->variantsUrl() }}" class="text-xs font-medium text-primary-600 hover:underline dark:text-primary-400">{{ __('editor.variants.manage') }}</a>
        </div>

        <div class="ms-auto flex flex-wrap items-center gap-2">
            <div class="flex rounded-lg bg-gray-100 p-0.5 dark:bg-white/5" role="group" aria-label="{{ __('editor.device.label') }}">
                <button type="button" x-on:click="device = 'desktop'" class="rounded-md px-3 py-1.5 text-sm font-medium" x-bind:class="device === 'desktop' ? 'bg-white text-primary-600 shadow-sm dark:bg-gray-800 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300'">
                    {{ __('editor.device.desktop') }}
                </button>
                <button type="button" x-on:click="device = 'mobile'" class="rounded-md px-3 py-1.5 text-sm font-medium" x-bind:class="device === 'mobile' ? 'bg-white text-primary-600 shadow-sm dark:bg-gray-800 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300'">
                    {{ __('editor.device.mobile') }}
                </button>
            </div>

            {{ $this->deliveryAction }}
            {{ $this->historyAction }}

            <x-filament::button tag="a" :href="$this->fullPreviewUrl()" target="_blank" color="gray" icon="heroicon-m-arrow-top-right-on-square" icon-position="after">
                {{ __('editor.actions.preview') }}
            </x-filament::button>

            {{ $this->saveDraftAction }}
            {{ $this->publishAction }}
        </div>
    </header>

    <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 overflow-y-auto p-4 lg:grid-cols-[17rem_minmax(0,1fr)_23rem] lg:overflow-hidden">
        {{-- Structure --}}
        <aside class="flex min-h-0 flex-col rounded-xl bg-white ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center justify-between px-4 pt-4">
                <h2 class="text-sm font-semibold text-gray-950 dark:text-white">{{ __('editor.structure.title') }}</h2>
                <span class="text-xs text-gray-500">{{ trans_choice('editor.structure.count', count($blocks), ['count' => count($blocks)]) }}</span>
            </div>
            <div class="px-4 pt-3">
                <button
                    type="button"
                    x-on:click="$dispatch('pb-open-store', { mode: 'insert' })"
                    class="w-full rounded-lg border border-dashed border-primary-400 px-3 py-2 text-sm font-semibold text-primary-600 hover:bg-primary-50 dark:text-primary-400 dark:hover:bg-primary-500/10"
                >+ {{ __('editor.structure.add') }}</button>
                <p class="mt-2 text-xs text-gray-500">{{ __('editor.structure.add_hint') }}</p>
            </div>

            <ol class="mt-3 min-h-0 flex-1 space-y-2 overflow-y-auto px-4 pb-4">
                @forelse ($blocks as $index => $block)
                    @php($blockComponent = $this->componentOf($block))
                    <li
                        wire:key="structure-{{ $block['id'] }}"
                        @class([
                            'flex items-center gap-1 rounded-lg p-2 ring-1',
                            'bg-primary-50 ring-primary-500 dark:bg-primary-500/10' => $block['id'] === $this->selectedBlockId,
                            'ring-gray-950/10 dark:ring-white/10' => $block['id'] !== $this->selectedBlockId,
                            'opacity-60' => $block['hidden'] ?? false,
                        ])
                    >
                        <button type="button" wire:click="selectBlock(@js($block['id']))" class="flex min-w-0 flex-1 items-start gap-2 text-start">
                            <span class="mt-0.5 w-4 shrink-0 text-xs text-gray-400">{{ $index + 1 }}</span>
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-950 dark:text-white">{{ $blockComponent?->label() ?? $block['component'] }}</span>
                                <span class="mt-1 flex flex-wrap gap-1">
                                    <x-filament::badge size="sm" color="gray">{{ $blockComponent?->categoryLabel() ?? __('editor.structure.unknown') }}</x-filament::badge>
                                    @if ($block['hidden'] ?? false)
                                        <x-filament::badge size="sm" color="warning">{{ __('editor.structure.hidden') }}</x-filament::badge>
                                    @elseif (! ($block['visibility']['mobile'] ?? true))
                                        <x-filament::badge size="sm" color="info">{{ __('editor.structure.hidden_mobile') }}</x-filament::badge>
                                    @endif
                                </span>
                            </span>
                        </button>

                        <x-filament::icon-button icon="heroicon-m-arrow-up" color="gray" size="sm" :label="__('editor.structure.move_up')" :disabled="$index === 0" wire:click="moveBlock({{ Js::from($block['id']) }}, -1)" />
                        <x-filament::icon-button icon="heroicon-m-arrow-down" color="gray" size="sm" :label="__('editor.structure.move_down')" :disabled="$index === count($blocks) - 1" wire:click="moveBlock({{ Js::from($block['id']) }}, 1)" />

                        <x-filament::dropdown placement="bottom-end" teleport>
                            <x-slot name="trigger">
                                <x-filament::icon-button icon="heroicon-m-ellipsis-horizontal" color="gray" size="sm" :label="__('editor.block_menu.label')" />
                            </x-slot>
                            <x-filament::dropdown.list>
                                <x-filament::dropdown.list.item icon="heroicon-m-pencil-square" wire:click="selectBlock({{ Js::from($block['id']) }})">{{ __('editor.block_menu.edit') }}</x-filament::dropdown.list.item>
                                <x-filament::dropdown.list.item icon="heroicon-m-document-duplicate" wire:click="duplicateBlock({{ Js::from($block['id']) }})">{{ __('editor.block_menu.duplicate') }}</x-filament::dropdown.list.item>
                                <x-filament::dropdown.list.item :icon="($block['hidden'] ?? false) ? 'heroicon-m-eye' : 'heroicon-m-eye-slash'" wire:click="toggleHidden({{ Js::from($block['id']) }})">
                                    {{ ($block['hidden'] ?? false) ? __('editor.block_menu.show') : __('editor.block_menu.hide') }}
                                </x-filament::dropdown.list.item>
                                <x-filament::dropdown.list.item icon="heroicon-m-device-phone-mobile" wire:click="toggleMobile({{ Js::from($block['id']) }})">
                                    {{ ($block['visibility']['mobile'] ?? true) ? __('editor.block_menu.hide_mobile') : __('editor.block_menu.show_mobile') }}
                                </x-filament::dropdown.list.item>
                                @if ($blockComponent)
                                    <x-filament::dropdown.list.item icon="heroicon-m-arrows-right-left" x-on:click="$wire.selectBlock({{ Js::from($block['id']) }}).then(() => $dispatch('pb-open-store', { mode: 'replace', category: {{ Js::from($blockComponent->category) }} }))">{{ __('editor.block_menu.replace') }}</x-filament::dropdown.list.item>
                                @endif
                                @can('components.create')
                                    <x-filament::dropdown.list.item icon="heroicon-m-bookmark" wire:click="mountAction('saveBlock', { block: {{ Js::from($block['id']) }} })">{{ __('editor.block_menu.save') }}</x-filament::dropdown.list.item>
                                @endcan
                                <x-filament::dropdown.list.item icon="heroicon-m-trash" color="danger" wire:click="mountAction('removeBlock', { block: {{ Js::from($block['id']) }} })">{{ __('editor.block_menu.remove') }}</x-filament::dropdown.list.item>
                            </x-filament::dropdown.list>
                        </x-filament::dropdown>
                    </li>
                @empty
                    <li class="rounded-lg border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500 dark:border-white/15">{{ __('editor.structure.empty') }}</li>
                @endforelse
            </ol>
        </aside>

        {{-- Preview --}}
        <section class="flex min-h-[32rem] flex-col overflow-hidden rounded-xl bg-white ring-1 ring-gray-950/5 lg:min-h-0 dark:bg-gray-900 dark:ring-white/10">
            <div class="flex items-center gap-2 border-b border-gray-200 px-4 py-2 dark:border-white/10">
                <span class="size-2.5 rounded-full bg-gray-300 dark:bg-white/20"></span>
                <span class="size-2.5 rounded-full bg-gray-300 dark:bg-white/20"></span>
                <span class="size-2.5 rounded-full bg-gray-300 dark:bg-white/20"></span>
                <span class="ms-2 truncate font-mono text-xs text-gray-500">{{ $address }}</span>
            </div>
            {{-- Desktop renders at a real 1280px width scaled to fit, so breakpoints match the live site. --}}
            <div x-ref="stage" wire:ignore class="relative min-h-0 flex-1 overflow-hidden bg-gray-100 dark:bg-gray-950">
                <iframe
                    x-ref="preview"
                    src="{{ $this->previewUrl() }}&selected={{ urlencode((string) $this->selectedBlockId) }}"
                    title="{{ __('editor.preview_title') }}"
                    class="absolute top-0 origin-top-left bg-white"
                    x-bind:style="`width: ${frameWidth}px; height: ${frameHeight}px; left: ${frameLeft}px; transform: scale(${scale});`"
                ></iframe>
            </div>
        </section>

        {{-- Block | Page panel --}}
        <aside class="flex min-h-0 flex-col rounded-xl bg-white ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="px-3 pt-3">
                <x-filament::tabs>
                    <x-filament::tabs.item :active="$panel === 'block'" wire:click="$set('panel', 'block')">{{ __('editor.panels.block') }}</x-filament::tabs.item>
                    <x-filament::tabs.item :active="$panel === 'page'" wire:click="$set('panel', 'page')">{{ __('editor.panels.page') }}</x-filament::tabs.item>
                </x-filament::tabs>
            </div>

            <div class="min-h-0 flex-1 overflow-y-auto p-4">
                @if ($panel === 'block')
                    @if ($selected && $selectedComponent)
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-950 dark:text-white">{{ $selectedComponent->label() }}</p>
                                <p class="text-xs text-gray-500">{{ __('editor.panel.category', ['category' => $selectedComponent->categoryLabel()]) }}</p>
                            </div>
                            <x-filament::button size="sm" color="gray" x-on:click="$dispatch('pb-open-store', { mode: 'replace', category: {{ Js::from($selectedComponent->category) }} })">
                                {{ __('editor.block_menu.replace') }}
                            </x-filament::button>
                        </div>
                        <div wire:key="block-form-{{ $selected['id'] }}">
                            {{ $this->blockForm }}
                        </div>
                    @else
                        <p class="text-sm text-gray-500">{{ __('editor.panel.empty') }}</p>
                    @endif
                @else
                    {{ $this->pageForm }}
                @endif
            </div>
        </aside>
    </div>

    <x-filament::modal id="component-store" width="7xl" :heading="__('components.store.title')" :description="__('components.store.description')">
        @include('filament.page-builder.component-store', ['catalog' => $this->storeCatalog(), 'canAdd' => true])
    </x-filament::modal>

    <x-filament-actions::modals />
</div>
