<?php

return [
    'system' => [
        'title' => 'System settings',
        'tabs' => [
            'identity' => 'Identity',
            'communication' => 'Communication',
            'behavior' => 'Behavior',
        ],
        'fields' => [
            'site_name' => 'System name',
            'logo_light' => 'Logo (light theme)',
            'logo_dark' => 'Logo (dark theme)',
            'logo_helper' => 'PNG, JPG, WEBP or SVG. Without a logo, the panel shows the system name as text.',
            'favicon' => 'Favicon',
            'favicon_helper' => 'ICO, PNG or SVG.',
            'primary_color' => 'Primary color',
            'mail_from_name' => 'Sender name',
            'mail_from_address' => 'Sender e-mail',
            'support_email' => 'Support e-mail',
            'support_phone' => 'Support phone',
            'email_footer' => 'E-mail footer',
            'email_footer_helper' => 'Text shown at the end of every e-mail sent by the system.',
            'timezone' => 'Timezone',
            'timezone_helper' => 'Only changes how dates and times are displayed. The database keeps storing them in UTC.',
            'locale' => 'Language',
            'locale_helper' => 'Applies to every user.',
            'password_reset_enabled' => 'Password reset',
            'password_reset_helper' => 'When turned off, the "Forgot password" link disappears from the login screen.',
            'maintenance_enabled' => 'Maintenance mode',
            'maintenance_helper' => 'When turned on, only users allowed to access during maintenance can use the panel.',
            'maintenance_message' => 'Maintenance message',
            'maintenance_message_helper' => 'Shown on the login screen while maintenance mode is on.',
        ],
        'locales' => [
            'pt_BR' => 'Portuguese (Brazil)',
            'en' => 'English',
            'es' => 'Spanish',
        ],
    ],
];
