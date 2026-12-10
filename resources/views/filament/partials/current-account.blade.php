@if ($account)
    <div data-current-account class="mb-2 rounded-lg bg-gray-50 px-3 py-2 dark:bg-white/5">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
            {{ __('navigation.current_account') }}
        </p>
        <p class="truncate text-sm font-semibold text-gray-950 dark:text-white" title="{{ $account->name }}">
            {{ $account->name }}
        </p>
    </div>
@endif
