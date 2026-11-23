<?php

return [
    'resource' => [
        'label' => 'Announcement',
        'plural' => 'Announcements',
        'navigation' => 'Announcements',
        'actions' => ['create' => 'New announcement', 'view' => 'View'],
    ],
    'fields' => [
        'title' => 'Title',
        'body' => 'Message',
        'audience' => 'Audience',
        'channels' => 'Channels',
        'channels_help' => 'Each person still receives it only through the channels they kept enabled in their profile.',
        'sent_at' => 'Sent at',
        'sender' => 'Sent by',
        'recipients' => 'Recipients',
    ],
    'audience' => ['all' => 'Everyone', 'roles' => 'Roles', 'users' => 'People'],
    'actions' => ['send' => 'Send'],
    'notification' => ['view' => 'View announcement', 'sent' => 'Announcement sent'],
];
