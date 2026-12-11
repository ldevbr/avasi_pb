<?php

namespace App\Support;

/**
 * Single source of truth for every permission the kit knows about.
 *
 * Permission identifiers are technical (English); labels and descriptions
 * are resolved through the translation files at call time, so they follow
 * the locale of the current request. `RoleAndPermissionSeeder` creates its
 * permissions from `names()`.
 */
final class PermissionCatalog
{
    /**
     * Permission names grouped by catalog group key.
     *
     * @var array<string, list<string>>
     */
    private const STRUCTURE = [
        'users' => [
            'users.view',
            'users.create',
            'users.update',
            'users.activate',
            'users.deactivate',
            'users.reset-password',
            'users.manage-roles',
            'users.delete',
        ],
        'roles' => [
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
            'roles.manage-permissions',
        ],
        'permissions' => [
            'permissions.view',
        ],
        'audit' => [
            'audit.view',
        ],
        'files' => [
            'files.view',
            'files.upload',
            'files.update',
            'files.manage-folders',
            'files.delete',
            'files.restore',
            'files.force-delete',
        ],
        'announcements' => [
            'announcements.view',
            'announcements.send',
        ],
        'settings' => [
            'settings.system.view',
            'settings.system.update',
        ],
        'system' => [
            'system.horizon',
            'system.access-during-maintenance',
        ],
        'catalog' => [
            'catalog.review',
        ],
        'sites' => [
            'sites.view',
            'sites.create',
            'sites.update',
            'sites.delete',
        ],
        'domains' => [
            'domains.view',
            'domains.create',
            'domains.update',
            'domains.delete',
        ],
        'pages' => [
            'pages.view',
            'pages.create',
            'pages.update',
            'pages.delete',
            'pages.publish',
        ],
        'delivery_profiles' => [
            'delivery_profiles.view',
            'delivery_profiles.create',
            'delivery_profiles.update',
            'delivery_profiles.delete',
        ],
        'themes' => [
            'themes.view',
            'themes.update',
        ],
        'components' => [
            'components.view',
            'components.create',
            'components.delete',
        ],
        'menus' => [
            'menus.view',
            'menus.create',
            'menus.update',
            'menus.delete',
        ],
        'forms' => [
            'forms.view',
            'forms.create',
            'forms.update',
            'forms.delete',
        ],
        'leads' => [
            'leads.view',
            'leads.update',
            'leads.export',
            'leads.delete',
        ],
        'contexts' => [
            'contexts.view',
            'contexts.create',
            'contexts.update',
            'contexts.delete',
        ],
        'creatives' => [
            'creatives.view',
            'creatives.create',
            'creatives.update',
            'creatives.delete',
            'creatives.sync',
        ],
    ];

    /**
     * Groups of the platform team: holding any of their permissions gives
     * access to the admin panel.
     *
     * @var list<string>
     */
    public const array STAFF_GROUPS = ['users', 'roles', 'permissions', 'audit', 'files', 'announcements', 'settings', 'system', 'catalog'];

    /**
     * Groups with translated labels, each holding its translated permissions.
     *
     * @return array<string, array{label: string, permissions: array<string, array{label: string, description: string}>}>
     */
    public static function groups(): array
    {
        $groups = [];
        $items = self::items();

        foreach (self::STRUCTURE as $group => $permissions) {
            $groups[$group] = [
                'label' => __('permissions.groups.'.$group),
                'permissions' => [],
            ];

            foreach ($permissions as $permission) {
                $groups[$group]['permissions'][$permission] = [
                    'label' => $items[$permission]['label'] ?? $permission,
                    'description' => $items[$permission]['description'] ?? '',
                ];
            }
        }

        return $groups;
    }

    /**
     * Every permission name in the catalog.
     *
     * @return list<string>
     */
    public static function names(): array
    {
        return array_merge(...array_values(self::STRUCTURE));
    }

    /**
     * Permission names of the given catalog groups, in catalog order.
     *
     * @param  list<string>  $groups
     * @return list<string>
     */
    public static function namesInGroups(array $groups): array
    {
        return array_merge(...array_values(array_intersect_key(self::STRUCTURE, array_flip($groups))));
    }

    /**
     * Translated label for a permission, falling back to the raw name when
     * the permission is not part of the catalog.
     */
    public static function label(string $permission): string
    {
        if (! in_array($permission, self::names(), true)) {
            return $permission;
        }

        return self::items()[$permission]['label'] ?? $permission;
    }

    /**
     * Translated label of the catalog group a permission belongs to, or an
     * empty string when the permission is not part of the catalog.
     */
    public static function groupLabel(string $permission): string
    {
        foreach (self::STRUCTURE as $group => $permissions) {
            if (in_array($permission, $permissions, true)) {
                return __('permissions.groups.'.$group);
            }
        }

        return '';
    }

    /**
     * Translated items indexed by permission name. Permission names contain
     * dots, so they cannot be addressed through nested translation keys.
     *
     * @return array<string, array{label: string, description: string}>
     */
    private static function items(): array
    {
        $items = __('permissions.items');

        return is_array($items) ? $items : [];
    }
}
