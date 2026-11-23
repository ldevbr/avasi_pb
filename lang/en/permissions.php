<?php

return [
    'groups' => [
        'users' => 'Access — Users',
        'roles' => 'Access — Roles',
        'permissions' => 'Access — Permissions',
        'audit' => 'Audit',
        'files' => 'Files',
        'announcements' => 'Announcements',
        'settings' => 'Settings',
        'system' => 'System',
    ],
    'items' => [
        'users.view' => [
            'label' => 'View Users',
            'description' => 'Allows browsing the list and details of users.',
        ],
        'users.create' => [
            'label' => 'Create Users',
            'description' => 'Allows creating new users.',
        ],
        'users.update' => [
            'label' => 'Edit Users',
            'description' => 'Allows changing the name and email of an existing user.',
        ],
        'users.activate' => [
            'label' => 'Activate Users',
            'description' => 'Allows reactivating a deactivated user.',
        ],
        'users.deactivate' => [
            'label' => 'Deactivate Users',
            'description' => 'Allows deactivating a user, preventing them from signing in.',
        ],
        'users.reset-password' => [
            'label' => 'Reset User Passwords',
            'description' => 'Allows setting a new password for another user.',
        ],
        'users.manage-roles' => [
            'label' => 'Manage User Roles',
            'description' => 'Allows choosing which roles each user holds.',
        ],
        'users.delete' => [
            'label' => 'Delete Users',
            'description' => 'Allows deleting a user that has no history in the system.',
        ],
        'roles.view' => [
            'label' => 'View Roles',
            'description' => 'Allows browsing roles and their permissions.',
        ],
        'roles.create' => [
            'label' => 'Create Roles',
            'description' => 'Allows creating new roles.',
        ],
        'roles.update' => [
            'label' => 'Edit Roles',
            'description' => 'Allows renaming a role.',
        ],
        'roles.delete' => [
            'label' => 'Delete Roles',
            'description' => 'Allows deleting a role that is neither structural nor in use.',
        ],
        'roles.manage-permissions' => [
            'label' => 'Manage Role Permissions',
            'description' => 'Allows choosing which permissions each role grants.',
        ],
        'permissions.view' => [
            'label' => 'View Permissions',
            'description' => 'Allows browsing the system permission catalog.',
        ],
        'audit.view' => [
            'label' => 'View Audit Log',
            'description' => 'Allows browsing the log of activity performed in the system.',
        ],
        'files.view' => [
            'label' => 'View Files',
            'description' => 'Allows browsing folders and viewing or downloading files.',
        ],
        'files.upload' => [
            'label' => 'Upload Files',
            'description' => 'Allows uploading new files.',
        ],
        'files.update' => [
            'label' => 'Edit Files',
            'description' => 'Allows renaming and moving files.',
        ],
        'files.manage-folders' => [
            'label' => 'Manage Folders',
            'description' => 'Allows creating, renaming and moving folders.',
        ],
        'files.delete' => [
            'label' => 'Delete Files',
            'description' => 'Allows sending files and folders to the trash.',
        ],
        'files.restore' => [
            'label' => 'Restore Files',
            'description' => 'Allows restoring items from the trash.',
        ],
        'files.force-delete' => [
            'label' => 'Permanently Delete Files',
            'description' => 'Allows permanently deleting items from the trash, with no way to recover them.',
        ],
        'announcements.view' => [
            'label' => 'View Announcements',
            'description' => 'Allows browsing the announcements that were sent.',
        ],
        'announcements.send' => [
            'label' => 'Send Announcements',
            'description' => 'Allows sending announcements to users.',
        ],
        'settings.system.view' => [
            'label' => 'View System Settings',
            'description' => 'Allows opening the system settings page.',
        ],
        'settings.system.update' => [
            'label' => 'Change System Settings',
            'description' => 'Allows saving changes to the system settings.',
        ],
        'system.horizon' => [
            'label' => 'Access Horizon',
            'description' => 'Allows monitoring and managing the processing queues through Horizon.',
        ],
        'system.access-during-maintenance' => [
            'label' => 'Access During Maintenance',
            'description' => 'Allows using the panel while the system is in maintenance mode.',
        ],
    ],
    'resource' => [
        'label' => 'Permission',
        'plural' => 'Permissions',
        'navigation' => 'Permissions',
        'fields' => [
            'permission' => 'Permission',
            'module' => 'Module',
            'roles' => 'Associated roles',
        ],
    ],
];
