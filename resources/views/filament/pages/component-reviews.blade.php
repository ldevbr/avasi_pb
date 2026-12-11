<x-filament-panels::page>
    @php($cards = $this->cards())
    <x-filament::section>
        <div class="flex flex-wrap items-end gap-3">
            <div class="w-44">
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="status" :aria-label="__('components.reviews.filters.status')">
                        @foreach (\App\Enums\ComponentReviewStatus::cases() as $option)
                            <option value="{{ $option->value }}">{{ $option->label() }}</option>
                        @endforeach
                        <option value="all">{{ __('components.reviews.filters.all_statuses') }}</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div class="w-52">
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="category" :aria-label="__('components.reviews.filters.category')">
                        <option value="">{{ __('components.reviews.filters.all_categories') }}</option>
                        @foreach ($this->categoryOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>
            <div class="min-w-56 flex-1">
                <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                    <x-filament::input type="search" wire:model.live.debounce.400ms="search" :placeholder="__('components.reviews.filters.search')" />
                </x-filament::input.wrapper>
            </div>
            {{ $this->approveFilteredAction }}
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
            <span>{{ __('components.reviews.count', ['count' => count($this->filtered())]) }}</span>
            <span class="mx-1 text-gray-300 dark:text-gray-600">·</span>
            <x-filament::link tag="button" wire:click="selectPage">{{ __('components.reviews.select_page') }}</x-filament::link>
            @if ($selected !== [])
                <x-filament::link tag="button" color="gray" wire:click="$set('selected', [])">{{ __('components.reviews.clear_selection') }}</x-filament::link>
                <div class="ms-auto flex gap-2">
                    {{ $this->approveAction }}
                    {{ $this->rejectAction }}
                    {{ $this->resetAction }}
                </div>
            @endif
        </div>
    </x-filament::section>

    @if ($cards === [])
        <p class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500 dark:border-white/15">{{ __('components.reviews.empty') }}</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
            @foreach ($cards as $card)
                <div wire:key="review-{{ $card['key'] }}" @class([
                    'flex flex-col overflow-hidden rounded-xl bg-white ring-1 dark:bg-gray-900',
                    'ring-primary-500 ring-2' => in_array($card['key'], $selected, true),
                    'ring-gray-950/10 dark:ring-white/10' => ! in_array($card['key'], $selected, true),
                ])>
                    <label class="relative block h-44 cursor-pointer overflow-hidden bg-gray-50 dark:bg-white/5">
                        @if ($card['thumbnail'])
                            <img src="{{ $card['thumbnail'] }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover object-left-top">
                        @endif
                        <input type="checkbox" value="{{ $card['key'] }}" wire:model.live="selected" class="absolute top-2 left-2 size-5 rounded border-gray-300 text-primary-600 shadow-sm">
                    </label>
                    <div class="flex flex-1 flex-col gap-2 p-3">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-sm font-semibold text-gray-950 dark:text-white">{{ $card['label'] }}</p>
                            <x-filament::badge :color="$card['status']->color()" size="sm" class="shrink-0">{{ $card['status']->label() }}</x-filament::badge>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            <span class="font-mono">{{ $card['key'] }}</span>
                            @if ($card['source'])
                                · {{ __('components.reviews.source', ['source' => $card['source']]) }}
                            @endif
                        </p>
                        <div class="mt-auto flex flex-wrap gap-2 pt-2">
                            <x-filament::button size="sm" color="gray" tag="a" :href="$card['preview']" target="_blank" icon="heroicon-m-arrow-top-right-on-square">
                                {{ __('components.reviews.actions.preview') }}
                            </x-filament::button>
                            @if ($card['status'] !== \App\Enums\ComponentReviewStatus::Approved)
                                {{ ($this->approveAction)(['components' => [$card['key']]]) }}
                            @endif
                            @if ($card['status'] !== \App\Enums\ComponentReviewStatus::Rejected)
                                {{ ($this->rejectAction)(['components' => [$card['key']]]) }}
                            @endif
                            @if ($card['status'] !== \App\Enums\ComponentReviewStatus::Pending)
                                {{ ($this->resetAction)(['components' => [$card['key']]]) }}
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($this->pageCount() > 1)
            <div class="flex items-center justify-center gap-3 text-sm">
                <x-filament::button size="sm" color="gray" wire:click="goToPage({{ $pageNumber - 1 }})" :disabled="$pageNumber <= 1">{{ __('components.reviews.previous') }}</x-filament::button>
                <span>{{ __('components.reviews.page', ['page' => $pageNumber, 'pages' => $this->pageCount()]) }}</span>
                <x-filament::button size="sm" color="gray" wire:click="goToPage({{ $pageNumber + 1 }})" :disabled="$pageNumber >= $this->pageCount()">{{ __('components.reviews.next') }}</x-filament::button>
            </div>
        @endif
    @endif
</x-filament-panels::page>
