<?php

return [
    'label' => 'User',
    'plural' => 'Users',
    'navigation' => 'Users',
    'fields' => [
        'name' => 'Name',
        'email' => 'Email',
        'password' => 'Password',
        'password_helper' => 'Leave blank to keep the current password.',
        'is_active' => 'Active',
        'is_active_helper' => 'Inactive users cannot sign in to the system.',
        'roles' => 'Roles',
        'created_at' => 'Created at',
        'updated_at' => 'Updated at',
        'new_password' => 'New password',
    ],
    'filters' => [
        'status' => 'Status',
        'all' => 'All',
        'active' => 'Active',
        'inactive' => 'Inactive',
        'role' => 'Role',
    ],
    'actions' => [
        'create' => 'New user',
        'edit' => 'Edit',
        'activate' => 'Activate',
        'deactivate' => 'Deactivate',
        'reset_password' => 'Reset password',
        'delete' => 'Delete',
        'delete_heading' => 'Delete user',
        'delete_description' => 'Are you sure you want to delete this user? This action cannot be undone.',
    ],
    'notifications' => [
        'activated' => 'User activated successfully.',
        'deactivated' => 'User deactivated successfully.',
        'password_reset' => 'Password reset successfully.',
    ],
    'delete_blocked' => [
        'self' => 'You cannot delete your own user.',
        'last_administrator' => 'This user cannot be deleted because it is the only Administrator in the system.',
        'has_relations_title' => 'This record cannot be deleted because it has related information.',
        'has_relations_body' => 'There is activity history or records linked to this user. Deactivate the user instead of deleting it.',
    ],
    'lockout' => [
        'self_deactivate' => 'You cannot deactivate your own user.',
        'last_administrator_deactivate' => 'This user cannot be deactivated because it is the only active Administrator in the system.',
        'last_administrator_role' => 'The Administrator role cannot be removed from the only active Administrator in the system.',
    ],
];
