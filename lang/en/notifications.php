<?php

return [
    'channels' => [
        'database' => 'Panel bell',
        'webpush' => 'Push on device',
        'mail' => 'E-mail',
    ],
    'types' => [
        'announcement' => [
            'label' => 'Announcements',
            'description' => 'Notices sent by the administration.',
        ],
        'domain_verified' => [
            'label' => 'Domain verified',
            'description' => 'When a custom domain starts pointing to the platform.',
        ],
        'domain_failing' => [
            'label' => 'Domain problem',
            'description' => 'When the DNS of a custom domain does not point to the platform.',
        ],
        'system_test' => [
            'label' => 'System test',
            'description' => 'Diagnostic notification sent by the test command.',
        ],
        'lead_received' => [
            'label' => 'New lead',
            'description' => 'When a form receives an accepted submission.',
        ],
        'lead_integration_failed' => [
            'label' => 'Lead integration failed',
            'description' => 'When a form webhook keeps failing after the retries.',
        ],
        'creatives_search_completed' => [
            'label' => 'Creative search completed',
            'description' => 'When an ad library search finishes.',
        ],
        'domain_provisioning_failed' => [
            'label' => 'Domain certificate not issued',
            'description' => 'When a verified custom domain does not get its SSL certificate in time.',
        ],
    ],
    'domain' => [
        'verified' => [
            'title' => 'Domain active',
            'body' => ':hostname is now live on the site :site.',
        ],
        'failing' => [
            'title' => 'Domain DNS problem',
            'body' => ':hostname does not point to the platform. Check the DNS of the site :site.',
        ],
        'view' => 'View domains',
        'provisioning_failed' => [
            'title' => 'SSL certificate not issued',
            'body' => 'The domain :hostname of site :site still has no SSL certificate. Check the DNS and use "Verify now".',
        ],
    ],
    'test' => [
        'title' => 'Test notification',
        'body' => 'Sent by the notifications:test command at :sent_at.',
        'open' => 'Open panel',
    ],
    'push' => [
        'not_configured' => 'Push notifications are not configured.',
        'default_body' => 'Tap to open.',
        'title' => 'Notifications on this device',
        'active_badge' => 'Active',
        'devices_registered' => 'Registered devices:',
        'enable' => 'Enable notifications on this device',
        'disable' => 'Disable on this device',
        'states' => [
            'unsupported' => 'This browser does not support push notifications.',
            'ios-install' => 'To receive notifications on iPhone/iPad: 1. Open the Share menu. 2. Tap "Add to Home Screen". 3. Open :app from the new icon. 4. Enable notifications.',
            'not-configured' => 'Push notifications have not been configured on this server yet.',
            'denied' => 'Notifications are blocked in this browser. To receive them, allow notifications for the site in the browser settings.',
            'default' => 'Get :app notices even when the panel is closed.',
            'granted' => 'Permission granted, but this device is not subscribed yet.',
            'active' => 'Active on this device.',
        ],
        'errors' => [
            'check' => 'Could not check notifications on this device.',
            'enable' => 'Could not enable notifications. Try again.',
            'disable' => 'Could not disable notifications. Try again.',
        ],
        'device' => [
            'browser' => 'Browser',
            'device' => 'device',
            'label' => ':browser on :platform',
        ],
    ],
    'commands' => [
        'user_not_found' => 'User not found: :email',
        'user' => 'User',
        'inactive' => 'INACTIVE',
        'vapid' => 'VAPID keys',
        'vapid_ok' => 'configured',
        'vapid_missing' => 'NOT configured (VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY)',
        'needs_https' => 'push requires HTTPS',
        'queue' => 'Queue',
        'devices' => 'Subscribed devices',
        'device' => 'Device',
        'service' => 'Service',
        'subscribed_at' => 'Subscribed at',
        'last_push' => 'Last push delivered',
        'never' => 'never',
        'sent_to_bell' => 'Notification sent to the bell.',
        'push_after_command' => 'Push sent to :count device(s) when the command ends, through the same path as real notifications. Run with --sync to see each device\'s answer.',
        'delivered' => '#:id: delivered to the push service (HTTP :status).',
        'expired' => '#:id: subscription expired (HTTP :status), removed; enable again on that device.',
        'failed' => '#:id: failed (HTTP :status): :reason',
        'error' => '#:id: error while sending: :message',
        'reason' => [
            'vapid' => 'Push NOT sent: VAPID keys missing in .env (run webpush:vapid and config:clear).',
            'inactive' => 'Push NOT sent: inactive user.',
            'no_device' => 'Push NOT sent: no subscribed device. In the user\'s browser: user menu, "Enable notifications on this device".',
            'default' => 'Push NOT sent.',
        ],
        'waiting' => 'Jobs waiting on the "default" queue (retries)',
        'failed_jobs' => 'Push retries that failed',
        'user_devices' => 'User devices',
        'no_devices' => 'No subscribed device: this user never enabled notifications on their device.',
        'last_bell' => 'Latest bell notifications',
        'no_bell' => 'No bell notification in the period.',
        'when' => 'When',
        'title' => 'Title',
        'read' => 'Read',
        'error_label' => 'Error',
        'verdict' => [
            'vapid' => 'Push is off: VAPID keys missing on this server (webpush:vapid --write and config:clear).',
            'inactive' => 'Inactive user: never receives push.',
            'no_device' => 'The user must enable notifications on their own device (user menu, "Enable notifications on this device").',
            'no_bell' => 'Nothing reached the bell: check that this user is a recipient and did not perform the action.',
            'ok' => 'All good: the last push was delivered to the push service after the last notification. If it did not show up on the device, check the browser/system notification permissions.',
            'rejected' => 'The bell received it, but the push service did not accept the delivery afterwards. Run `notifications:test :email --sync` to see each device\'s answer.',
            'queue_stuck' => 'Retries are stopped or failing in the queue (check Horizon).',
        ],
    ],
    'lead' => [
        'received' => [
            'title' => 'New lead on :form',
            'body' => ':lead submitted the form :form.',
        ],
        'integration_failed' => [
            'title' => 'Webhook failed on :form',
            'body' => 'Lead :lead was not delivered to the webhook. You can resend it in the Leads screen.',
        ],
        'view' => 'View leads',
    ],
    'creatives' => [
        'search_completed' => [
            'title' => 'Search ":term" completed',
            'body' => ':new new, :known already known.',
        ],
        'view' => 'View creatives',
    ],
];
