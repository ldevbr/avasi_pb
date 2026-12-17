{{--
    Component store. $catalog comes from storeCatalog(); $canAdd shows the
    "Adicionar" buttons (editor). Cards show the component screenshot
    (thumbnail) when there is one, else a scaled live preview. Opened with
    the window event pb-open-store { mode: insert|replace, category? }.
--}}
<div
    x-data="{
        catalog: @js($catalog),
        canAdd: @js($canAdd),
        mode: 'insert',
        category: 'all',
        search: '',
        previewing: null,
        previewDevice: 'desktop',
        get categories() {
            return this.mode === 'replace'
                ? this.catalog.categories.filter((category) => category.key !== 'saved')
                : this.catalog.categories
        },
        get items() {
            const term = this.search.trim().toLowerCase()
            const pool = this.mode === 'replace' ? this.catalog.components : [...this.catalog.saved, ...this.catalog.components]

            return pool
                .filter((item) => this.category === 'all' || item.category === this.category)
                .filter((item) => term === '' || (item.label + ' ' + (item.description ?? '') + ' ' + item.tags.join(' ')).toLowerCase().includes(term))
        },
        get heading() {
            const category = this.catalog.categories.find((category) => category.key === this.category)

            return category ? category.label : @js(__('components.store.all'))
        },
        add(item, event) {
            if (this.mode === 'replace') {
                $wire.replaceComponent(item.key)
            } else {
                $wire.addComponent(item.key, item.id ?? null)
            }

            if (this.mode === 'replace' || ! event.shiftKey) {
                $dispatch('close-modal', { id: 'component-store' })
            }
        },
    }"
    x-on:pb-open-store.window="mode = $event.detail.mode ?? 'insert'; category = $event.detail.category ?? 'all'; search = ''; previewing = null; $dispatch('open-modal', { id: 'component-store' })"
    class="relative"
>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <x-filament::input.wrapper class="flex-1" prefix-icon="heroicon-m-magnifying-glass">
            <x-filament::input type="search" x-model.debounce.200ms="search" :placeholder="__('components.store.search')" />
        </x-filament::input.wrapper>
        <p class="text-sm text-gray-500" x-show="mode === 'replace'">{{ __('components.store.replace_hint') }}</p>
        @if ($canAdd)
            <p class="text-sm text-gray-500" x-show="mode === 'insert'">{{ __('components.store.insert_hint') }}</p>
        @endif
    </div>

    <div class="mt-4 grid gap-6 md:grid-cols-[13rem_minmax(0,1fr)]">
        <nav class="space-y-1">
            <button
                type="button"
                x-show="mode !== 'replace'"
                x-on:click="category = 'all'"
                x-bind:class="category === 'all' ? 'bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5'"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium"
            >
                <span>{{ __('components.store.all') }}</span>
                <span class="text-xs text-gray-500" x-text="catalog.components.length + catalog.saved.length"></span>
            </button>
            <template x-for="item in categories" x-bind:key="item.key">
                <button
                    type="button"
                    x-on:click="category = item.key"
                    x-bind:class="category === item.key ? 'bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-400' : 'text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5'"
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium"
                >
                    <span x-text="item.label"></span>
                    <span class="text-xs text-gray-500" x-text="item.count"></span>
                </button>
            </template>
        </nav>

        <div class="min-w-0">
            <p class="mb-3 text-sm text-gray-600 dark:text-gray-300">
                <span class="font-semibold text-gray-950 dark:text-white" x-text="heading"></span>
                · <span x-text="items.length"></span> {{ __('components.store.components') }}
            </p>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="item in items" x-bind:key="(item.id ?? 'c') + '-' + item.key">
                    <div class="flex flex-col overflow-hidden rounded-xl ring-1 ring-gray-950/10 dark:ring-white/10">
                        <div class="relative h-40 overflow-hidden bg-gray-50 dark:bg-white/5">
                            <template x-if="item.thumbnail">
                                <img x-bind:src="item.thumbnail" alt="" loading="lazy" class="absolute inset-0 size-full object-cover object-left-top">
                            </template>
                            <template x-if="! item.thumbnail">
                                <iframe
                                    x-bind:src="item.preview"
                                    loading="lazy"
                                    tabindex="-1"
                                    aria-hidden="true"
                                    class="pointer-events-none absolute top-0 left-0 origin-top-left"
                                    style="width: 1280px; height: 640px; transform: scale(0.25);"
                                ></iframe>
                            </template>
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-3">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold text-gray-950 dark:text-white" x-text="item.label"></p>
                                <template x-if="item.review">
                                    <x-filament::badge color="warning" size="sm" class="shrink-0">{{ __('components.store.in_review') }}</x-filament::badge>
                                </template>
                            </div>
                            <template x-if="item.description">
                                <p class="text-xs leading-snug text-gray-500 dark:text-gray-400" x-text="item.description"></p>
                            </template>
                            <div class="flex flex-wrap gap-1">
                                <template x-for="tag in item.tags" x-bind:key="tag">
                                    <span class="rounded-md bg-gray-100 px-1.5 py-0.5 text-xs text-gray-600 dark:bg-white/10 dark:text-gray-300" x-text="tag"></span>
                                </template>
                            </div>
                            <div class="mt-auto flex gap-2 pt-2">
                                <x-filament::button size="sm" color="gray" class="flex-1" x-on:click="previewing = item">
                                    {{ __('components.store.preview') }}
                                </x-filament::button>
                                @if ($canAdd)
                                    <x-filament::button size="sm" class="flex-1" x-on:click="add(item, $event)">
                                        <span x-text="mode === 'replace' ? @js(__('components.store.use')) : @js(__('components.store.add'))"></span>
                                    </x-filament::button>
                                @else
                                    <template x-if="item.id">
                                        <x-filament::button size="sm" color="danger" outlined class="flex-1" x-on:click="$wire.mountAction('deleteSaved', { saved: item.id })">
                                            {{ __('components.saved.delete') }}
                                        </x-filament::button>
                                    </template>
                                @endif
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <p x-show="items.length === 0" class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500 dark:border-white/15">
                {{ __('components.store.empty') }}
            </p>
        </div>
    </div>

    <div x-show="previewing" x-cloak class="absolute inset-0 z-10 flex flex-col rounded-xl bg-white p-4 shadow-xl ring-1 ring-gray-950/10 dark:bg-gray-900 dark:ring-white/10">
        <div class="flex flex-wrap items-center gap-3">
            <p class="font-semibold text-gray-950 dark:text-white" x-text="previewing?.label"></p>
            <div class="flex rounded-lg bg-gray-100 p-0.5 dark:bg-white/5">
                <button type="button" x-on:click="previewDevice = 'desktop'" class="rounded-md px-3 py-1 text-sm" x-bind:class="previewDevice === 'desktop' ? 'bg-white shadow-sm dark:bg-gray-800' : ''">{{ __('editor.device.desktop') }}</button>
                <button type="button" x-on:click="previewDevice = 'mobile'" class="rounded-md px-3 py-1 text-sm" x-bind:class="previewDevice === 'mobile' ? 'bg-white shadow-sm dark:bg-gray-800' : ''">{{ __('editor.device.mobile') }}</button>
            </div>
            <div class="ms-auto flex gap-2">
                @if ($canAdd)
                    <x-filament::button size="sm" x-on:click="add(previewing, $event); previewing = null">
                        <span x-text="mode === 'replace' ? @js(__('components.store.use')) : @js(__('components.store.add'))"></span>
                    </x-filament::button>
                @endif
                <x-filament::button size="sm" color="gray" x-on:click="previewing = null">{{ __('components.store.back') }}</x-filament::button>
            </div>
        </div>
        <div class="mt-3 min-h-0 flex-1 overflow-auto rounded-lg bg-gray-100 p-3 dark:bg-gray-950">
            <iframe x-bind:src="previewing?.preview" class="mx-auto h-full min-h-[24rem] rounded-lg bg-white" x-bind:style="previewDevice === 'mobile' ? 'width: 390px' : 'width: 100%'"></iframe>
        </div>
    </div>
</div>
