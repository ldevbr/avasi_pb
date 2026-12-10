<div class="space-y-3">
    @forelse ($versions as $version)
        <div wire:key="version-{{ $version->id }}" class="rounded-lg p-3 ring-1 ring-gray-950/10 dark:ring-white/10">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-filament::badge :color="match ($version->status) {
                            \App\Enums\PageVersionStatus::Published => 'success',
                            \App\Enums\PageVersionStatus::Scheduled => 'info',
                            default => 'gray',
                        }">{{ $version->status->label() }}</x-filament::badge>
                        <span class="text-sm text-gray-950 dark:text-white">
                            @if ($version->scheduled_for && $version->status === \App\Enums\PageVersionStatus::Scheduled)
                                {{ __('editor.history.scheduled_for', ['at' => $version->scheduled_for->translatedFormat(__('common.datetime_format'))]) }}
                            @else
                                {{ ($version->published_at ?? $version->created_at)->translatedFormat(__('common.datetime_format')) }}
                            @endif
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $version->author?->name ?? __('editor.history.unknown_author') }}
                        · {{ trans_choice('editor.structure.count', count($version->blocks ?? []), ['count' => count($version->blocks ?? [])]) }}
                    </p>
                    @if (filled($version->note))
                        <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">{{ $version->note }}</p>
                    @endif
                </div>
                <x-filament::button
                    size="sm"
                    color="gray"
                    wire:click="restoreVersion({{ $version->id }})"
                    wire:confirm="{{ __('editor.history.restore_confirm') }}"
                >{{ __('editor.history.restore') }}</x-filament::button>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-500">{{ __('editor.history.empty') }}</p>
    @endforelse
</div>
