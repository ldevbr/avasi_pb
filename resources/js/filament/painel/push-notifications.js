/**
 * "Notifications on this device" control (user menu, see resources/views/
 * filament/partials/push-notifications.blade.php). Exposed as a global Alpine
 * data factory. Permission is ONLY requested inside enable(), i.e. after the
 * user's click, never on load. All texts come translated from the server.
 */
import { isPushSupported, needsHomeScreenInstall, resolvePushState, urlBase64ToUint8Array } from '../../push/push-state.js';

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

async function request(method, url, body) {
    const response = await fetch(url, {
        method,
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(body ?? {}),
    });

    if (! response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }

    return response.json();
}

window.pushNotifications = ({ publicKey, configured, storeUrl, destroyUrl, statusUrl, messages }) => ({
    state: 'unsupported',
    devices: 0,
    busy: false,
    error: null,
    registration: null,

    get message() {
        return messages.states[this.state];
    },

    async init() {
        if (! isPushSupported(window)) {
            this.state = resolvePushState({ supported: false, iosInstall: needsHomeScreenInstall(window) });

            return;
        }

        try {
            this.registration = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
            await this.refresh();
        } catch (error) {
            this.error = messages.errors.check;
            this.state = resolvePushState({ supported: true, configured, permission: Notification.permission, active: false });
        }
    },

    async refresh() {
        const subscription = await this.registration.pushManager.getSubscription();
        const status = await request('POST', statusUrl, { endpoint: subscription?.endpoint ?? null });

        this.devices = status.devices;
        this.state = resolvePushState({ supported: true, configured: status.configured, permission: Notification.permission, active: status.active });
    },

    async enable() {
        this.busy = true;
        this.error = null;

        try {
            const permission = Notification.permission === 'default' ? await Notification.requestPermission() : Notification.permission;

            if (permission !== 'granted') {
                this.state = resolvePushState({ supported: true, configured, permission, active: false });

                return;
            }

            const registration = this.registration ?? await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.getSubscription()
                ?? await registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: urlBase64ToUint8Array(publicKey) });
            const json = subscription.toJSON();
            const status = await request('POST', storeUrl, {
                endpoint: json.endpoint,
                keys: json.keys,
                contentEncoding: (window.PushManager.supportedContentEncodings || ['aes128gcm'])[0],
            });

            this.devices = status.devices;
            this.state = resolvePushState({ supported: true, configured: status.configured, permission, active: status.active });
        } catch (error) {
            this.error = messages.errors.enable;
        } finally {
            this.busy = false;
        }
    },

    async disable() {
        this.busy = true;
        this.error = null;

        try {
            const subscription = await this.registration?.pushManager.getSubscription();

            if (subscription) {
                const status = await request('DELETE', destroyUrl, { endpoint: subscription.endpoint });
                await subscription.unsubscribe();
                this.devices = status.devices;
            }

            this.state = resolvePushState({ supported: true, configured, permission: Notification.permission, active: false });
        } catch (error) {
            this.error = messages.errors.disable;
        } finally {
            this.busy = false;
        }
    },
});
