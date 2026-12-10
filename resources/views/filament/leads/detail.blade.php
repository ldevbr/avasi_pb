<div class="space-y-6">
    @if ($lead->status === \App\Enums\LeadStatus::Blocked)
        <div class="rounded-lg bg-danger-50 p-4 text-sm text-danger-700 dark:bg-danger-500/10 dark:text-danger-400">
            <p class="font-semibold">
                @if ($lead->blocked_rule)
                    {{ __('leads.blocked_by_rule', ['rule' => $lead->blocked_rule, 'form' => $lead->form?->name]) }}
                @else
                    {{ __('leads.blocked') }}
                @endif
            </p>
            @if (filled($lead->block_reason))
                <p class="mt-1">{{ __('leads.shown_message', ['message' => $lead->block_reason]) }}</p>
            @endif
        </div>
    @endif

    <dl class="grid grid-cols-3 gap-x-4 gap-y-2 text-sm">
        @foreach ($lead->data ?? [] as $key => $value)
            <dt class="text-gray-500 dark:text-gray-400">{{ $key }}</dt>
            <dd class="col-span-2 break-words text-gray-950 dark:text-white">{{ is_array($value) ? implode(', ', $value) : (is_bool($value) ? ($value ? __('common.yes') : __('common.no')) : ($value ?? '—')) }}</dd>
        @endforeach
        <dt class="text-gray-500 dark:text-gray-400">{{ __('leads.fields.page') }}</dt>
        <dd class="col-span-2 text-gray-950 dark:text-white">{{ $lead->page?->publicPath() ?? '—' }}@if ($lead->variant) · {{ __('leads.variant', ['key' => $lead->variant->key]) }}@endif</dd>
        <dt class="text-gray-500 dark:text-gray-400">{{ __('leads.fields.form') }}</dt>
        <dd class="col-span-2 text-gray-950 dark:text-white">{{ $lead->form?->name ?? '—' }}</dd>
        <dt class="text-gray-500 dark:text-gray-400">UTMs</dt>
        <dd class="col-span-2 text-gray-950 dark:text-white">{{ collect($lead->utm ?? [])->filter()->implode(' / ') ?: '—' }}</dd>
        <dt class="text-gray-500 dark:text-gray-400">{{ __('leads.fields.tags') }}</dt>
        <dd class="col-span-2 flex flex-wrap gap-1">
            @forelse ($lead->tags ?? [] as $tag)
                <x-filament::badge color="gray" size="sm">{{ $tag }}</x-filament::badge>
            @empty
                <span class="text-gray-950 dark:text-white">—</span>
            @endforelse
        </dd>
    </dl>

    <div>
        <p class="text-sm font-semibold text-gray-950 dark:text-white">{{ __('leads.integrations') }}</p>
        @if ($lead->status === \App\Enums\LeadStatus::Blocked)
            <p class="mt-1 text-sm text-gray-500">{{ __('leads.integrations_blocked') }}</p>
        @elseif ($lead->status === \App\Enums\LeadStatus::AcceptedWithoutIntegrations)
            <p class="mt-1 text-sm text-gray-500">{{ __('leads.integrations_skipped') }}</p>
        @else
            <ul class="mt-2 space-y-1 text-sm">
                @forelse ($lead->deliveries as $delivery)
                    <li class="flex items-center gap-2">
                        <x-filament::badge :color="$delivery->success ? 'success' : 'danger'" size="sm">{{ $delivery->status_code ?? '—' }}</x-filament::badge>
                        <span class="text-gray-500">{{ $delivery->created_at->translatedFormat(__('common.datetime_format')) }}</span>
                        @if ($delivery->error)
                            <span class="truncate text-danger-600">{{ $delivery->error }}</span>
                        @endif
                    </li>
                @empty
                    <li class="text-gray-500">{{ __('leads.no_deliveries') }}</li>
                @endforelse
            </ul>
        @endif
    </div>
</div>
