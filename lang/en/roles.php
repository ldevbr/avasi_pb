<?php

return [
    'names' => [
        'Administrator' => 'Administrator',
        'User' => 'User',
        'Customer' => 'Customer',
    ],
    'resource' => [
        'label' => 'Role',
        'plural' => 'Roles',
        'navigation' => 'Access roles',
        'fields' => [
            'name' => 'Name',
            'permissions' => 'Permissions',
            'created_at' => 'Created at',
        ],
        'actions' => [
            'create' => 'New role',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'delete_heading' => 'Delete access role',
            'delete_description' => 'Are you sure you want to delete this access role? This action cannot be undone.',
        ],
        'delete_blocked' => [
            'structural' => 'This role cannot be deleted because it is a structural role of the system.',
            'in_use_title' => 'This record cannot be deleted because it has related information.',
            'in_use_body' => 'There are users linked to this access role. Remove that link before deleting it.',
        ],
    ],
];
