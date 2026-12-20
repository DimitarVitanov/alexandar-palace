<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Staff accounts and roles (route permission: users.manage).
 *
 * Safety rules:
 *  - nobody can change their own role/permissions or delete themselves;
 *  - the last administrator can never be demoted or deleted;
 *  - a non-admin holding users.manage (a "Specific user") cannot touch admins or users with
 *    permissions they lack, cannot assign the Admin role and can only grant permissions they
 *    have themselves (no privilege escalation).
 */
class UserController extends Controller
{
    private const NOT_ALLOWED = 'Only administrators can manage this account (it is an admin or has permissions you do not have).';

    public function index(Request $request)
    {
        $actor = $request->user();
        $adminCount = User::admins()->count();

        $users = User::orderBy('name')->get()->map(function (User $user) use ($actor, $adminCount) {
            $role = $user->effectiveRole();
            $isSelf = $actor->is($user);
            $canEdit = $this->mayManage($actor, $user);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'role' => $role,
                'role_label' => Permissions::roleLabel($role),
                'permissions_count' => $role === Permissions::ROLE_CUSTOM ? count($user->permissionList()) : null,
                'can_edit' => $canEdit,
                'can_delete' => $canEdit && ! $isSelf && ! ($user->isAdmin() && $adminCount <= 1),
            ];
        });

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Admin/Users/Form', $this->formProps($request->user()));
    }

    public function store(Request $request)
    {
        $actor = $request->user();
        $validated = $request->validate($this->rules());

        [$role, $permissions] = $this->resolveAccess($request, $validated, null);
        $this->guardAssignment($actor, null, $role, $permissions);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'permissions' => $permissions,
        ]);

        return redirect()->route('admin.users.index')->with('success', __('User created successfully.'));
    }

    public function edit(Request $request, User $user)
    {
        abort_unless($this->mayManage($request->user(), $user), 403, self::NOT_ALLOWED);

        return Inertia::render('Admin/Users/Form', [
            ...$this->formProps($request->user(), $user),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'role' => $user->effectiveRole(),
                'permissions' => $user->effectiveRole() === Permissions::ROLE_CUSTOM ? $user->permissionList() : [],
            ],
        ]);
    }

    public function update(Request $request, User $user)
    {
        $actor = $request->user();
        abort_unless($this->mayManage($actor, $user), 403, self::NOT_ALLOWED);

        $validated = $request->validate($this->rules($user));

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = Hash::make($validated['password']);
        }

        // Never lock yourself out (or promote yourself): your own role and permissions stay as they are.
        if (! $actor->is($user)) {
            [$role, $permissions] = $this->resolveAccess($request, $validated, $user);
            $this->guardAssignment($actor, $user, $role, $permissions);

            $attributes['role'] = $role;
            $attributes['permissions'] = $permissions;
        }

        $user->update($attributes);

        return back()->with('success', __('User updated successfully.'));
    }

    public function destroy(Request $request, User $user)
    {
        $actor = $request->user();

        if ($actor->is($user)) {
            return back()->with('error', __('You cannot delete your own account.'));
        }

        if (! $this->mayManage($actor, $user)) {
            return back()->with('error', __(self::NOT_ALLOWED));
        }

        if ($user->isAdmin() && User::admins()->count() <= 1) {
            return back()->with('error', __('The last administrator cannot be deleted.'));
        }

        $user->delete();

        return back()->with('success', __('User deleted successfully.'));
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(?User $user = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => $user ? 'nullable|string|min:8' : 'required|string|min:8',
            'role' => ['nullable', 'string', Rule::in(Permissions::roles())],
            'permissions' => ['nullable', 'array', 'required_if:role,'.Permissions::ROLE_CUSTOM],
            'permissions.*' => ['string', 'distinct', Rule::in(Permissions::all())],
            // Legacy clients (before roles existed) send only is_admin.
            'is_admin' => 'sometimes|boolean',
        ];
    }

    /**
     * Role + stored permission list from the request. Without a `role` field the legacy
     * `is_admin` flag is honoured; without either, the role is left unchanged.
     *
     * @return array{0: ?string, 1: ?array<int, string>}
     */
    protected function resolveAccess(Request $request, array $validated, ?User $user): array
    {
        if ($request->exists('role')) {
            $role = $validated['role'] ?? null;
        } elseif ($request->has('is_admin')) {
            $role = $request->boolean('is_admin') ? Permissions::ROLE_ADMIN : null;
        } else {
            $role = $user?->effectiveRole();
        }

        $role = $role ?: null;

        if ($role !== Permissions::ROLE_CUSTOM) {
            return [$role, null];
        }

        $permissions = $request->exists('permissions') || ! $user
            ? ($validated['permissions'] ?? [])
            : $user->permissionList();

        return [$role, Permissions::expand($permissions)];
    }

    /**
     * @param  array<int, string>|null  $permissions
     */
    protected function guardAssignment(User $actor, ?User $target, ?string $role, ?array $permissions): void
    {
        $granted = Permissions::forRole($role, $permissions);

        if (! $actor->isAdmin()) {
            if ($role === Permissions::ROLE_ADMIN) {
                throw ValidationException::withMessages(['role' => 'Only administrators can assign the Admin role.']);
            }

            $missing = array_diff($granted, $actor->permissionList());

            if ($missing) {
                throw ValidationException::withMessages([
                    $role === Permissions::ROLE_CUSTOM ? 'permissions' : 'role' => 'You can only grant permissions you have yourself.',
                ]);
            }
        }

        if ($target?->isAdmin() && $role !== Permissions::ROLE_ADMIN && User::admins()->count() <= 1) {
            throw ValidationException::withMessages(['role' => 'This is the last administrator. Make another user an admin first.']);
        }
    }

    /**
     * Admins may manage everyone. Other users.manage holders may only manage users who are not
     * admins and have no permission they lack themselves.
     */
    protected function mayManage(User $actor, User $target): bool
    {
        if ($actor->isAdmin()) {
            return true;
        }

        return ! $target->isAdmin() && ! array_diff($target->permissionList(), $actor->permissionList());
    }

    /**
     * @return array<string, mixed>
     */
    protected function formProps(User $actor, ?User $target = null): array
    {
        $isAdmin = $actor->isAdmin();
        $grantable = $actor->permissionList();
        $roles = Permissions::rolesForUi();

        foreach ($roles as &$role) {
            $role['assignable'] = $isAdmin || (
                $role['value'] !== Permissions::ROLE_ADMIN
                && ($role['custom'] || ! array_diff($role['permissions'], $grantable))
            );
        }
        unset($role);

        return [
            'roles' => $roles,
            'modules' => Permissions::modulesForUi(),
            'grantable' => $grantable,
            'isSelf' => $target !== null && $actor->is($target),
        ];
    }
}
