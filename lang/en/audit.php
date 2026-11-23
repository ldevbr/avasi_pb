<?php

return [
    'navigation' => 'Audit log',
    'title' => 'Audit log',
    'subheading' => 'History of administrative changes: users, roles, permissions, files, announcements and settings.',
    'system' => 'System',
    'file_changed' => 'changed',
    'columns' => [
        'date' => 'Date/time',
        'user' => 'User',
        'entity' => 'Entity',
        'action' => 'Action',
        'changes' => 'Changes',
    ],
    'filters' => [
        'period' => 'Period',
        'user' => 'User',
        'entity' => 'Entity type',
        'from' => 'From',
        'until' => 'Until',
    ],
    'empty' => [
        'heading' => 'No changes recorded.',
        'description' => 'Administrative changes will appear here.',
    ],
    'log_names' => [
        'user' => 'User',
        'role' => 'Role',
        'permission' => 'Permission',
        'file' => 'File',
        'folder' => 'Folder',
        'announcement' => 'Announcement',
        'settings' => 'Settings',
    ],
    'events' => [
        'created' => 'Created',
        'updated' => 'Updated',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'activated' => 'Activated',
        'deactivated' => 'Deactivated',
        'uploaded' => 'Uploaded',
        'renamed' => 'Renamed',
        'moved' => 'Moved',
        'sent' => 'Sent',
        'force-deleted' => 'Permanently deleted',
    ],
];
