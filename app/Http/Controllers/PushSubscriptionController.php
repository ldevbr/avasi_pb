<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Notifications\Channels\WebPushChannel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * "Notificações neste dispositivo":
 * registers, checks and removes the Web Push subscription of THIS browser
 * for the AUTHENTICATED user — the owner is always the session user, never
 * a user_id sent by the browser. Panel-only (CSRF via the web group,
 * throttled); guests get 401.
 * The endpoint is never echoed back.
 */
class PushSubscriptionController extends Controller
{
    public const SESSION_KEY = 'push_subscription_hash';

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->is_active, 401);
        abort_unless(WebPushChannel::isConfigured(), 503, __('notifications.push.not_configured'));

        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url', 'starts_with:https://', 'max:2048'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        $hash = PushSubscription::hashEndpoint($data['endpoint']);

        // Same browser, another user logged in now: the device moves to them.
        PushSubscription::query()->updateOrCreate(['endpoint_hash' => $hash], [
            'user_id' => $user->id,
            'endpoint' => $data['endpoint'],
            'public_key' => $data['keys']['p256dh'],
            'auth_token' => $data['keys']['auth'],
            'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
            'device_label' => $this->deviceLabel((string) $request->userAgent()),
        ]);

        $request->session()->put(self::SESSION_KEY, $hash);

        return $this->state($request, $hash);
    }

    public function status(Request $request): JsonResponse
    {
        abort_unless($request->user() !== null, 401);

        $endpoint = $request->validate(['endpoint' => ['nullable', 'string', 'max:2048']])['endpoint'] ?? null;

        return $this->state($request, $endpoint ? PushSubscription::hashEndpoint($endpoint) : null);
    }

    public function destroy(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 401);

        $endpoint = $request->validate(['endpoint' => ['required', 'string', 'max:2048']])['endpoint'];
        $hash = PushSubscription::hashEndpoint($endpoint);

        $user->pushSubscriptions()->where('endpoint_hash', $hash)->delete();
        $request->session()->forget(self::SESSION_KEY);

        return $this->state($request, $hash);
    }

    private function state(Request $request, ?string $hash): JsonResponse
    {
        $subscriptions = $request->user()->pushSubscriptions();

        return response()->json([
            'configured' => WebPushChannel::isConfigured(),
            'active' => $hash !== null && (clone $subscriptions)->where('endpoint_hash', $hash)->exists(),
            'devices' => $subscriptions->count(),
        ]);
    }

    /**
     * "Chrome on Android" — only to tell devices apart, never identity.
     */
    private function deviceLabel(string $userAgent): string
    {
        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => __('notifications.push.device.browser'),
        };

        $platform = match (true) {
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'iPhone'), str_contains($userAgent, 'iPad') => 'iOS',
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Mac OS') => 'macOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => __('notifications.push.device.device'),
        };

        return __('notifications.push.device.label', ['browser' => $browser, 'platform' => $platform]);
    }
}
