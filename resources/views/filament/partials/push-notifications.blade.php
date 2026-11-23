<div
    x-data="pushNotifications(@js([
        'publicKey' => (string) config('services.webpush.public_key'),
        'configured' => \App\Notifications\Channels\WebPushChannel::isConfigured(),
        'storeUrl' => route('push-subscriptions.store'),
        'destroyUrl' => route('push-subscriptions.destroy'),
        'statusUrl' => route('push-subscriptions.status'),
        'messages' => [
            'states' => __('notifications.push.states', ['app' => app(\App\Support\SystemSettingsReader::class)->siteName()]),
            'errors' => __('notifications.push.errors'),
        ],
    ]))"
    class="border-b border-gray-100 px-3 py-2.5 text-sm dark:border-white/10"
    data-push-notifications
>
    <div class="flex items-center justify-between gap-2">
        <span class="font-medium text-gray-950 dark:text-white">{{ __('notifications.push.title') }}</span>
        <span
            x-show="state === 'active'"
            x-cloak
            class="rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-700 dark:bg-success-500/10 dark:text-success-400"
        >{{ __('notifications.push.active_badge') }}</span>
    </div>

    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400" x-text="message"></p>
    <p class="mt-1 text-xs text-danger-600" x-show="error" x-cloak x-text="error"></p>
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400" x-show="devices > 0" x-cloak x-text="@js(__('notifications.push.devices_registered')) + ' ' + devices"></p>

    <div class="mt-2" x-show="state === 'default' || state === 'granted'" x-cloak>
        <x-filament::button size="xs" icon="heroicon-o-bell-alert" x-on:click.stop="enable()" x-bind:disabled="busy">
            {{ __('notifications.push.enable') }}
        </x-filament::button>
    </div>

    <div class="mt-2" x-show="state === 'active'" x-cloak>
        <x-filament::button size="xs" color="gray" icon="heroicon-o-bell-slash" x-on:click.stop="disable()" x-bind:disabled="busy">
            {{ __('notifications.push.disable') }}
        </x-filament::button>
    </div>
</div>
