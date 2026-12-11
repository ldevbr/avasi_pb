<?php

return [
    'groups' => [
        'delivery_profiles' => 'Delivery profiles',
        'users' => 'Access — Users',
        'roles' => 'Access — Roles',
        'permissions' => 'Access — Permissions',
        'audit' => 'Audit',
        'files' => 'Files',
        'announcements' => 'Announcements',
        'settings' => 'Settings',
        'system' => 'System',
        'catalog' => 'Component catalog',
        'sites' => 'Sites',
        'domains' => 'Domains',
        'pages' => 'Pages',
        'themes' => 'Themes',
        'components' => 'Components',
        'menus' => 'Menus',
        'forms' => 'Forms',
        'leads' => 'Leads',
        'contexts' => 'Contexts',
        'creatives' => 'Creatives',
    ],
    'items' => [
        'delivery_profiles.view' => [
            'label' => 'View delivery profiles',
            'description' => 'Allows viewing profiles in the account.',
        ],
        'delivery_profiles.create' => [
            'label' => 'Create delivery profiles',
            'description' => 'Allows creating profiles in the account.',
        ],
        'delivery_profiles.update' => [
            'label' => 'Edit delivery profiles',
            'description' => 'Allows editing profiles in the account.',
        ],
        'delivery_profiles.delete' => [
            'label' => 'Delete delivery profiles',
            'description' => 'Allows deleting profiles of the account; pages and domains that use them stop using them.',
        ],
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
        'catalog.review' => [
            'label' => 'Review Components',
            'description' => 'Allows approving or rejecting generated components before they reach the store.',
        ],
        'sites.view' => [
            'label' => 'View Sites',
            'description' => 'Allows viewing the account\'s sites.',
        ],
        'sites.create' => [
            'label' => 'Create Sites',
            'description' => 'Allows creating new sites.',
        ],
        'sites.update' => [
            'label' => 'Edit Sites',
            'description' => 'Allows changing a site\'s data and settings.',
        ],
        'sites.delete' => [
            'label' => 'Delete Sites',
            'description' => 'Allows archiving and deleting sites.',
        ],
        'domains.view' => [
            'label' => 'View Domains',
            'description' => 'Allows viewing the sites\' domains.',
        ],
        'domains.create' => [
            'label' => 'Add Domains',
            'description' => 'Allows adding custom domains to sites.',
        ],
        'domains.update' => [
            'label' => 'Edit Domains',
            'description' => 'Allows verifying domains and setting the primary domain.',
        ],
        'domains.delete' => [
            'label' => 'Remove Domains',
            'description' => 'Allows removing custom domains from a site.',
        ],
        'pages.view' => [
            'label' => 'View Pages',
            'description' => 'Allows viewing site pages and opening the editor.',
        ],
        'pages.create' => [
            'label' => 'Create Pages',
            'description' => 'Allows creating and duplicating pages.',
        ],
        'pages.update' => [
            'label' => 'Edit Pages',
            'description' => 'Allows editing page blocks, SEO and settings.',
        ],
        'pages.delete' => [
            'label' => 'Delete Pages',
            'description' => 'Allows deleting pages.',
        ],
        'pages.publish' => [
            'label' => 'Publish Pages',
            'description' => 'Allows publishing, scheduling and unpublishing pages.',
        ],
        'themes.view' => [
            'label' => 'View Themes',
            'description' => 'Allows viewing site themes.',
        ],
        'themes.update' => [
            'label' => 'Edit Themes',
            'description' => 'Allows changing site theme colors, fonts and shapes.',
        ],
        'components.view' => [
            'label' => 'View Components',
            'description' => 'Allows browsing the component store and the account\'s saved components.',
        ],
        'components.create' => [
            'label' => 'Save Components',
            'description' => 'Allows saving blocks as account components.',
        ],
        'components.delete' => [
            'label' => 'Delete Components',
            'description' => 'Allows deleting the account\'s saved components.',
        ],
        'menus.view' => [
            'label' => 'View Menus',
            'description' => 'Allows viewing site menus.',
        ],
        'menus.create' => [
            'label' => 'Create Menus',
            'description' => 'Allows creating and duplicating menus.',
        ],
        'menus.update' => [
            'label' => 'Edit Menus',
            'description' => 'Allows changing menu items.',
        ],
        'menus.delete' => [
            'label' => 'Delete Menus',
            'description' => 'Allows deleting menus.',
        ],
        'forms.view' => [
            'label' => 'View Forms',
            'description' => 'Allows viewing site forms.',
        ],
        'forms.create' => [
            'label' => 'Create Forms',
            'description' => 'Allows creating and duplicating forms.',
        ],
        'forms.update' => [
            'label' => 'Edit Forms',
            'description' => 'Allows changing form fields, rules and integrations.',
        ],
        'forms.delete' => [
            'label' => 'Delete Forms',
            'description' => 'Allows deleting forms.',
        ],
        'leads.view' => [
            'label' => 'View Leads',
            'description' => 'Allows viewing form submissions.',
        ],
        'leads.update' => [
            'label' => 'Manage Leads',
            'description' => 'Allows accepting blocked leads, adding tags and resending integrations.',
        ],
        'leads.export' => [
            'label' => 'Export Leads',
            'description' => 'Allows exporting leads as CSV.',
        ],
        'leads.delete' => [
            'label' => 'Delete Leads',
            'description' => 'Allows deleting leads (data protection).',
        ],
        'contexts.view' => [
            'label' => 'View Contexts',
            'description' => 'Allows viewing contexts and their data.',
        ],
        'contexts.create' => [
            'label' => 'Create Contexts',
            'description' => 'Allows creating contexts and adding data to them.',
        ],
        'contexts.update' => [
            'label' => 'Edit Contexts',
            'description' => 'Allows changing contexts and their data.',
        ],
        'contexts.delete' => [
            'label' => 'Delete Contexts',
            'description' => 'Allows deleting contexts and their data.',
        ],
        'creatives.view' => [
            'label' => 'View Creatives',
            'description' => 'Allows viewing cataloged creatives.',
        ],
        'creatives.create' => [
            'label' => 'Create Creatives',
            'description' => 'Allows cataloging creatives manually.',
        ],
        'creatives.update' => [
            'label' => 'Edit Creatives',
            'description' => 'Allows classifying, marking as reference and linking creatives.',
        ],
        'creatives.delete' => [
            'label' => 'Discard Creatives',
            'description' => 'Allows discarding and restoring creatives.',
        ],
        'creatives.sync' => [
            'label' => 'Search Creatives',
            'description' => 'Allows searching the ad library and syncing the ads account.',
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
