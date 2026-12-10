<?php

return [
    'resource' => [
        'label' => 'Site',
        'plural' => 'Sites',
        'navigation' => 'Sites',
    ],
    'navigation_settings' => 'Settings',
    'sections' => [
        'details' => [
            'title' => 'Site details',
            'description' => 'The name identifies the site in the panel and is shown while it is under construction.',
        ],
    ],
    'fields' => [
        'name' => 'Name',
        'primary_domain' => 'Primary domain',
        'status' => 'Status',
        'updated_at' => 'Updated at',
        'pages' => 'Pages',
        'contexts' => 'Context',
    ],
    'statuses' => [
        'active' => 'Active',
        'archived' => 'Archived',
    ],
    'actions' => [
        'create' => 'New site',
        'open' => 'Open',
        'domains' => 'Domains',
        'view_live' => 'View live',
        'archive' => 'Archive',
        'archive_heading' => 'Archive site',
        'archive_description' => 'The site goes offline on every domain. Its data is kept.',
        'delete' => 'Delete',
        'delete_heading' => 'Delete site',
        'delete_description' => 'The site and all its domains will be deleted. This cannot be undone.',
        'pages' => 'Pages and variants',
        'theme' => 'Site theme',
    ],
    'notifications' => [
        'created' => 'Site created.',
        'archived' => 'Site archived.',
        'deleted' => 'Site deleted.',
    ],
];
