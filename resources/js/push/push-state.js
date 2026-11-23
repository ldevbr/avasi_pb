/**
 * Pure helpers of the "Notifications on this device" control (no DOM, no
 * browser globals) — tested by tests/js/push-notifications.test.js.
 */

/**
 * Feature detection only (never the user agent): a secure context with
 * Service Worker + Push + Notifications.
 */
export function isPushSupported(win) {
    return Boolean(
        win
        && win.isSecureContext
        && win.navigator
        && 'serviceWorker' in win.navigator
        && 'PushManager' in win
        && 'Notification' in win,
    );
}

/**
 * iOS/iPadOS expose `navigator.standalone`; when it is false and push is not
 * available, the app must first be added to the Home Screen.
 */
export function needsHomeScreenInstall(win) {
    return Boolean(win && win.navigator && win.navigator.standalone === false && ! isPushSupported(win));
}

/**
 * @returns {'unsupported'|'ios-install'|'not-configured'|'denied'|'default'|'granted'|'active'}
 */
export function resolvePushState({ supported, iosInstall = false, configured, permission, active }) {
    if (! supported) {
        return iosInstall ? 'ios-install' : 'unsupported';
    }

    if (! configured) {
        return 'not-configured';
    }

    if (permission === 'denied') {
        return 'denied';
    }

    if (active && permission === 'granted') {
        return 'active';
    }

    return permission === 'granted' ? 'granted' : 'default';
}

/**
 * VAPID public key (base64url) → Uint8Array for PushManager.subscribe().
 */
export function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);

    return Uint8Array.from(raw, (char) => char.charCodeAt(0));
}
