<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\Permissions;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Staff access is driven by `role` (config/permissions.php):
 *   admin | manager | receptionist | custom ("Specific user", uses `permissions`) | null (no admin access).
 *
 * Backward compatibility: the legacy `is_admin` flag is kept. A user with is_admin = true and
 * no role is treated as an admin, and whenever `role` changes, is_admin is set to
 * (role === 'admin'), so is_admin always means "full administrator".
 */
#[Fillable(['name', 'email', 'password', 'is_admin', 'role', 'permissions'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @var array{0: string, 1: array<int, string>}|null */
    private ?array $resolvedPermissions = null;

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('role')) {
                $user->is_admin = $user->role === Permissions::ROLE_ADMIN;
            }

            // Only "Specific user" keeps an own permission list.
            if ($user->role !== Permissions::ROLE_CUSTOM && $user->permissions !== null) {
                $user->permissions = null;
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'permissions' => 'array',
        ];
    }

    /**
     * The role that is actually applied: the `role` column when it is a known role,
     * otherwise "admin" for legacy is_admin users, otherwise null (not staff).
     */
    public function effectiveRole(): ?string
    {
        if ($this->role !== null && $this->role !== '') {
            return Permissions::roleExists($this->role) ? $this->role : null;
        }

        return $this->is_admin ? Permissions::ROLE_ADMIN : null;
    }

    public function roleLabel(): string
    {
        return Permissions::roleLabel($this->effectiveRole());
    }

    /** Has any admin panel access (any role). */
    public function isStaff(): bool
    {
        return $this->effectiveRole() !== null;
    }

    public function isAdmin(): bool
    {
        return $this->effectiveRole() === Permissions::ROLE_ADMIN;
    }

    /**
     * Resolved permission keys (role preset, or the custom list incl. implied permissions).
     *
     * @return array<int, string>
     */
    public function permissionList(): array
    {
        $role = $this->effectiveRole();
        $custom = $role === Permissions::ROLE_CUSTOM ? (array) ($this->permissions ?? []) : [];
        $cacheKey = $role.'|'.json_encode($custom);

        if ($this->resolvedPermissions === null || $this->resolvedPermissions[0] !== $cacheKey) {
            $this->resolvedPermissions = [$cacheKey, Permissions::forRole($role, $custom)];
        }

        return $this->resolvedPermissions[1];
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissionList(), true);
    }

    /** First admin page this user may open (dashboard when allowed), or null. */
    public function adminHomeUrl(): ?string
    {
        return $this->isStaff() ? Permissions::homeUrl($this->permissionList()) : null;
    }

    /**
     * Users that are full administrators (role "admin", or legacy is_admin without a role).
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->where('role', Permissions::ROLE_ADMIN)
                ->orWhere(fn (Builder $legacy) => $legacy->where(fn (Builder $q) => $q->whereNull('role')->orWhere('role', ''))->where('is_admin', true));
        });
    }
}
