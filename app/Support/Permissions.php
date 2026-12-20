<?php

namespace App\Support;

/**
 * Reads the admin permission catalogue and role presets from config/permissions.php.
 *
 * Permissions are plain strings ("bookings.manage"). Every permission is also a
 * Gate (see PermissionServiceProvider), so routes use `can:bookings.manage`.
 */
class Permissions
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_MANAGER = 'manager';

    public const ROLE_RECEPTIONIST = 'receptionist';

    public const ROLE_CUSTOM = 'custom';

    /**
     * Every permission key, in catalogue (sidebar) order.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        $keys = [];

        foreach (config('permissions.modules', []) as $module) {
            foreach (array_keys($module['permissions'] ?? []) as $key) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    public static function exists(string $permission): bool
    {
        return in_array($permission, self::all(), true);
    }

    /**
     * Flat map: permission => definition (label, description, route, implies, module).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function definitions(): array
    {
        $definitions = [];

        foreach (config('permissions.modules', []) as $moduleKey => $module) {
            foreach ($module['permissions'] ?? [] as $key => $definition) {
                $definitions[$key] = $definition + ['module' => $moduleKey];
            }
        }

        return $definitions;
    }

    /**
     * Adds implied permissions (e.g. bookings.manage -> bookings.view), drops
     * unknown keys and returns the list in catalogue order.
     *
     * @param  array<int, string>  $permissions
     * @return array<int, string>
     */
    public static function expand(array $permissions): array
    {
        $definitions = self::definitions();
        $granted = [];
        $queue = array_values(array_filter($permissions, 'is_string'));

        while ($queue) {
            $permission = array_shift($queue);

            if (isset($granted[$permission]) || ! isset($definitions[$permission])) {
                continue;
            }

            $granted[$permission] = true;

            foreach ($definitions[$permission]['implies'] ?? [] as $implied) {
                $queue[] = $implied;
            }
        }

        return array_values(array_filter(self::all(), fn (string $key) => isset($granted[$key])));
    }

    /**
     * @return array<int, string>
     */
    public static function roles(): array
    {
        return array_keys(config('permissions.roles', []));
    }

    public static function roleExists(?string $role): bool
    {
        return $role !== null && in_array($role, self::roles(), true);
    }

    public static function roleLabel(?string $role): string
    {
        if (! self::roleExists($role)) {
            return 'No access';
        }

        return config("permissions.roles.{$role}.label", ucfirst((string) $role));
    }

    /**
     * Permissions of a role. For the custom role ("Specific user") the user's own list is used.
     *
     * @param  array<int, string>|null  $custom
     * @return array<int, string>
     */
    public static function forRole(?string $role, ?array $custom = null): array
    {
        if (! self::roleExists($role)) {
            return [];
        }

        $preset = config("permissions.roles.{$role}.permissions");

        if ($preset === null) {
            return self::expand($custom ?? []);
        }

        if ($preset === '*') {
            $except = config("permissions.roles.{$role}.except", []);

            return array_values(array_diff(self::all(), $except));
        }

        return self::expand((array) $preset);
    }

    /**
     * The first admin URL a user with these permissions may open (dashboard first,
     * then sidebar order), or null when they have no page at all.
     *
     * @param  array<int, string>  $permissions
     */
    public static function homeUrl(array $permissions): ?string
    {
        foreach (self::definitions() as $key => $definition) {
            $route = $definition['route'] ?? null;

            if ($route && in_array($key, $permissions, true) && app('router')->has($route)) {
                return route($route, [], false);
            }
        }

        return null;
    }

    /**
     * Catalogue for the permission matrix in Admin -> Users.
     *
     * @return array<int, array{key: string, label: string, permissions: array<int, array<string, mixed>>}>
     */
    public static function modulesForUi(): array
    {
        $modules = [];

        foreach (config('permissions.modules', []) as $moduleKey => $module) {
            $permissions = [];

            foreach ($module['permissions'] ?? [] as $key => $definition) {
                $permissions[] = [
                    'key' => $key,
                    'label' => $definition['label'] ?? $key,
                    'description' => $definition['description'] ?? null,
                    'implies' => array_values($definition['implies'] ?? []),
                ];
            }

            $modules[] = [
                'key' => $moduleKey,
                'label' => $module['label'] ?? ucfirst($moduleKey),
                'permissions' => $permissions,
            ];
        }

        return $modules;
    }

    /**
     * Role presets for Admin -> Users.
     *
     * @return array<int, array{value: string, label: string, description: ?string, custom: bool, permissions: array<int, string>}>
     */
    public static function rolesForUi(): array
    {
        $roles = [];

        foreach (config('permissions.roles', []) as $key => $role) {
            $roles[] = [
                'value' => $key,
                'label' => $role['label'] ?? ucfirst($key),
                'description' => $role['description'] ?? null,
                'custom' => ($role['permissions'] ?? null) === null,
                'permissions' => ($role['permissions'] ?? null) === null ? [] : self::forRole($key),
            ];
        }

        return $roles;
    }
}
