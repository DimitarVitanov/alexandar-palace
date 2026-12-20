<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/**
 * One Gate per permission in config/permissions.php, so routes can use
 * `->middleware('can:bookings.manage')` and code can call `$user->can('bookings.manage')`.
 */
class PermissionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (Permissions::all() as $permission) {
            Gate::define($permission, fn (User $user) => $user->hasPermission($permission));
        }
    }
}
