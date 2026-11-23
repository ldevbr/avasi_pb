/**
 * Service worker: Web Push only. No offline cache, no fetch handler: it only
 * shows the notification of a push and opens/focuses the target when clicked.
 *
 * Registered with scope "/" by resources/js/filament/painel/push-notifications.js.
 */
const FALLBACK_PATH = '/painel';

self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

/**
 * Only a URL of this same origin is ever opened; anything else falls back
 * to the panel home.
 */
function sameOriginUrl(url) {
    try {
        const target = new URL(url || FALLBACK_PATH, self.location.origin);

        return target.origin === self.location.origin ? target.href : new URL(FALLBACK_PATH, self.location.origin).href;
    } catch {
        return new URL(FALLBACK_PATH, self.location.origin).href;
    }
}

function parsePayload(event) {
    try {
        return event.data ? event.data.json() : {};
    } catch {
        return { body: event.data ? event.data.text() : '' };
    }
}

self.addEventListener('push', (event) => {
    const payload = parsePayload(event);

    event.waitUntil(self.registration.showNotification(payload.title || 'Notification', {
        body: payload.body || '',
        icon: payload.icon || '/images/pwa/icon-192.png',
        badge: payload.badge || '/images/pwa/badge-72.png',
        tag: payload.tag || undefined,
        renotify: Boolean(payload.tag),
        data: { url: sameOriginUrl(payload.url), type: payload.type || null, entityId: payload.entity_id ?? null },
    }));
});

/**
 * Reuses an open window of the app (navigating it to the record) or opens a
 * new one. A user whose session expired simply lands on the login page.
 */
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const url = sameOriginUrl(event.notification.data && event.notification.data.url);

    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const existing = windows.find((client) => new URL(client.url).origin === self.location.origin);

        if (existing) {
            try {
                const navigated = existing.navigate ? await existing.navigate(url) : null;

                return (navigated || existing).focus();
            } catch {
                // Uncontrolled windows cannot be navigated: open a new one.
            }
        }

        return self.clients.openWindow(url);
    })());
});
