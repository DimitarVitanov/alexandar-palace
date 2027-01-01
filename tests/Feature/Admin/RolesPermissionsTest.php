<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Booking;
use App\Models\CongressContact;
use App\Models\ContactRequest;
use App\Models\CourtSetting;
use App\Models\Room;
use App\Models\SpaBooking;
use App\Models\TennisCourtBooking;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Staff roles (config/permissions.php): admin, manager, receptionist, custom ("Specific user").
 */
class RolesPermissionsTest extends AdminTestCase
{
    /**
     * One representative page per module => the permission it needs.
     *
     * @return array<string, string>
     */
    protected static function pages(): array
    {
        return [
            '/admin/homepage' => 'homepage.manage',
            '/admin/pages' => 'pages.manage',
            '/admin/rooms' => 'rooms.manage',
            '/admin/rooms/create' => 'rooms.manage',
            '/admin/room-prices' => 'room_prices.manage',
            '/admin/room-units' => 'room_availability.manage',
            '/admin/room-availability' => 'room_availability.manage',
            '/admin/menu' => 'menu.manage',
            '/admin/news' => 'news.manage',
            '/admin/gallery' => 'gallery.manage',
            '/admin/testimonials' => 'testimonials.manage',
            '/admin/seo' => 'seo.manage',
            '/admin/bookings' => 'bookings.view',
            '/admin/bookings/calendar' => 'bookings.view',
            '/admin/bookings/create' => 'bookings.manage',
            '/admin/tennis-court-bookings' => 'court_bookings.view',
            '/admin/tennis-court-bookings/calendar' => 'court_bookings.view',
            '/admin/spa/bookings' => 'spa_bookings.view',
            '/admin/spa/bookings/calendar' => 'spa_bookings.view',
            '/admin/spa/bookings/create' => 'spa_bookings.manage',
            '/admin/contacts' => 'inquiries.view',
            '/admin/congress-contacts' => 'inquiries.view',
            '/admin/celebration-contacts' => 'inquiries.view',
            '/admin/newsletter' => 'newsletter.manage',
            '/admin/court-settings' => 'courts.manage',
            '/admin/spa/services' => 'spa_services.manage',
            '/admin/settings' => 'settings.manage',
            '/admin/translations' => 'translations.manage',
            '/admin/email-templates' => 'email_templates.manage',
            '/admin/users' => 'users.manage',
            '/admin/users/create' => 'users.manage',
        ];
    }

    /**
     * @return array<string, array{0: string, 1: array<int, string>|null}>
     */
    public static function staffRoles(): array
    {
        return [
            'admin' => ['admin', null],
            'manager' => ['manager', null],
            'receptionist' => ['receptionist', null],
            'specific user (news + inquiries)' => ['custom', ['news.manage', 'inquiries.view']],
            'specific user (spa only)' => ['custom', ['spa_bookings.manage', 'spa_services.manage']],
            'legacy is_admin without role' => ['legacy', null],
        ];
    }

    protected function staff(string $role, ?array $permissions = null): User
    {
        if ($role === 'legacy') {
            return User::factory()->create(['is_admin' => true]);
        }

        return User::factory()->role($role, $permissions)->create();
    }

    // ----------------------------------------------------------------- role matrix

    #[DataProvider('staffRoles')]
    public function test_every_module_is_allowed_or_forbidden_according_to_the_role(string $role, ?array $permissions): void
    {
        $user = $this->staff($role, $permissions);
        $granted = $user->permissionList();

        foreach (self::pages() as $uri => $permission) {
            $response = $this->actingAs($user)->get($uri);

            if (in_array($permission, $granted, true)) {
                $this->assertSame(200, $response->status(), "[{$role}] should open {$uri} ({$permission}).");
            } else {
                $this->assertSame(403, $response->status(), "[{$role}] must not open {$uri} ({$permission}).");
                $response->assertInertia(fn (Assert $page) => $page->component('Admin/Forbidden'));
            }
        }
    }

    public function test_role_presets_match_the_brief(): void
    {
        $all = Permissions::all();

        $this->assertSame($all, $this->staff('admin')->permissionList());
        $this->assertSame($all, $this->staff('legacy')->permissionList());
        $this->assertSame(array_values(array_diff($all, ['users.manage'])), $this->staff('manager')->permissionList());
        $this->assertEqualsCanonicalizing([
            'dashboard.view', 'bookings.view', 'bookings.manage', 'court_bookings.view', 'court_bookings.manage',
            'spa_bookings.view', 'spa_bookings.manage', 'inquiries.view',
        ], $this->staff('receptionist')->permissionList());

        // Specific user: exactly what was ticked, plus what it implies
        $this->assertEqualsCanonicalizing(
            ['bookings.view', 'bookings.manage', 'news.manage', 'media.upload'],
            $this->staff('custom', ['bookings.manage', 'news.manage'])->permissionList(),
        );
    }

    public function test_non_staff_are_sent_home_and_guests_to_login(): void
    {
        $user = $this->nonAdmin();
        $this->assertFalse($user->isStaff());

        foreach (['/admin', '/admin/bookings', '/admin/users', '/admin/settings'] as $uri) {
            $this->actingAs($user)->get($uri)->assertRedirect('/');
        }
        $this->actingAs($user)->post('/admin/media/upload')->assertRedirect('/');

        // An unknown role string grants nothing
        $odd = User::factory()->create(['role' => 'superuser']);
        $this->assertFalse($odd->isStaff());
        $this->actingAs($odd)->get('/admin')->assertRedirect('/');

        auth()->logout();
        $this->get('/admin/bookings')->assertRedirect('/login');
    }

    // ----------------------------------------------------------------- view vs manage

    public function test_receptionist_handles_bookings_but_cannot_touch_content_settings_or_users(): void
    {
        $receptionist = $this->staff('receptionist');
        $booking = Booking::factory()->create();

        $this->actingAs($receptionist)->post("/admin/bookings/{$booking->id}/confirm")->assertRedirect()->assertSessionHas('success');
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        $room = Room::factory()->create(['name' => ['en' => 'Suite']]);
        $this->actingAs($receptionist)->put("/admin/rooms/{$room->slug}", ['name' => ['en' => 'Hacked']])->assertForbidden();
        $this->actingAs($receptionist)->delete("/admin/rooms/{$room->slug}")->assertForbidden();
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);

        $this->actingAs($receptionist)->put('/admin/settings', ['settings' => ['site_name' => 'Hacked']])->assertForbidden();
        $this->actingAs($receptionist)->post('/admin/users', [
            'name' => 'Evil', 'email' => 'evil@example.com', 'password' => 'password123', 'role' => 'admin',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'evil@example.com']);

        // Reads inquiries but cannot delete them or change recipients
        $contact = ContactRequest::create(['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Hi']);
        $congress = CongressContact::create(['name' => 'Bo', 'email' => 'bo@example.com', 'subject' => 'Event', 'message' => 'Hi']);
        $this->actingAs($receptionist)->get("/admin/contacts/{$contact->id}")->assertOk();
        $this->actingAs($receptionist)->delete("/admin/contacts/{$contact->id}")->assertForbidden();
        $this->actingAs($receptionist)->delete("/admin/congress-contacts/{$congress->id}")->assertForbidden();
        $this->actingAs($receptionist)->post('/admin/congress-contacts/recipients', ['emails' => 'x@example.com'])->assertForbidden();
        $this->assertDatabaseHas('contact_requests', ['id' => $contact->id]);
        $this->assertDatabaseHas('congress_contacts', ['id' => $congress->id]);
    }

    public function test_view_permission_alone_cannot_change_bookings(): void
    {
        $viewer = $this->staff('custom', ['bookings.view', 'court_bookings.view', 'spa_bookings.view']);

        $booking = Booking::factory()->create();
        $this->actingAs($viewer)->get('/admin/bookings')->assertOk();
        $this->actingAs($viewer)->get("/admin/bookings/{$booking->id}")->assertOk();
        $this->actingAs($viewer)->get('/admin/bookings/create')->assertForbidden();
        $this->actingAs($viewer)->post("/admin/bookings/{$booking->id}/confirm")->assertForbidden();
        $this->actingAs($viewer)->post("/admin/bookings/{$booking->id}/cancel")->assertForbidden();
        $this->actingAs($viewer)->post("/admin/bookings/{$booking->id}/check-in")->assertForbidden();
        $this->actingAs($viewer)->put("/admin/bookings/{$booking->id}", ['status' => 'cancelled'])->assertForbidden();
        $this->actingAs($viewer)->delete("/admin/bookings/{$booking->id}")->assertForbidden();
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);

        $court = TennisCourtBooking::factory()->forCourt(CourtSetting::factory()->create())->create();
        $this->actingAs($viewer)->get("/admin/tennis-court-bookings/{$court->id}")->assertOk();
        $this->actingAs($viewer)->post("/admin/tennis-court-bookings/{$court->id}/confirm")->assertForbidden();
        $this->actingAs($viewer)->delete("/admin/tennis-court-bookings/{$court->id}")->assertForbidden();
        $this->actingAs($viewer)->post('/admin/tennis-court-bookings/recipients', ['emails' => 'x@example.com'])->assertForbidden();
        $this->assertDatabaseHas('tennis_court_bookings', ['id' => $court->id, 'status' => $court->status]);

        $spa = SpaBooking::factory()->create();
        $this->actingAs($viewer)->get("/admin/spa/bookings/{$spa->id}")->assertOk();
        $this->actingAs($viewer)->post("/admin/spa/bookings/{$spa->id}/confirm")->assertForbidden();
        $this->actingAs($viewer)->delete("/admin/spa/bookings/{$spa->id}")->assertForbidden();
        $this->assertSame(SpaBooking::STATUS_PENDING, $spa->fresh()->status);
    }

    public function test_custom_permissions_are_respected_and_imply_what_they_need(): void
    {
        Storage::fake('paradise');

        $editor = $this->staff('custom', ['news.manage']);

        $this->assertTrue($editor->can('news.manage'));
        $this->assertTrue($editor->can('media.upload'), 'Editors with an image picker can upload.');
        $this->assertFalse($editor->can('rooms.manage'));
        $this->assertFalse($editor->can('dashboard.view'));

        $this->actingAs($editor)->get('/admin/news')->assertOk();
        $this->actingAs($editor)->get('/admin/rooms')->assertForbidden();
        $this->actingAs($editor)
            ->postJson('/admin/media/upload', ['file' => UploadedFile::fake()->image('a.jpg', 10, 10)])
            ->assertCreated();

        // fetch() callers (the image picker) get JSON, not an HTML/Inertia page
        $this->actingAs($this->staff('receptionist'))
            ->postJson('/admin/media/upload', ['file' => UploadedFile::fake()->image('a.jpg', 10, 10)])
            ->assertForbidden()
            ->assertJsonStructure(['message']);
    }

    public function test_every_permission_is_a_gate(): void
    {
        $receptionist = $this->staff('receptionist');

        foreach (Permissions::all() as $permission) {
            $this->assertTrue(Gate::has($permission), "Gate [{$permission}] is not defined.");
            $this->assertSame($receptionist->hasPermission($permission), $receptionist->can($permission), $permission);
        }

        $this->assertTrue($receptionist->can('bookings.manage'));
        $this->assertFalse($receptionist->can('settings.manage'));
    }

    // ----------------------------------------------------------------- forbidden page, dashboard, login

    public function test_forbidden_page_is_an_inertia_page_for_inertia_visits(): void
    {
        $receptionist = $this->staff('receptionist');

        $this->actingAs($receptionist)
            ->withHeaders([
                'X-Inertia' => 'true',
                'X-Requested-With' => 'XMLHttpRequest',
                'X-Inertia-Version' => (string) app(HandleInertiaRequests::class)->version(request()),
            ])
            ->get('/admin/settings')
            ->assertForbidden()
            ->assertHeader('X-Inertia', 'true')
            ->assertJsonPath('component', 'Admin/Forbidden')
            ->assertJsonPath('props.home', '/admin')
            ->assertJsonPath('props.auth.user.role', 'receptionist');
    }

    public function test_dashboard_forwards_users_without_dashboard_access_to_their_first_page(): void
    {
        $this->actingAs($this->staff('receptionist'))->get('/admin')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Dashboard'));

        $this->actingAs($this->staff('custom', ['inquiries.view', 'news.manage']))->get('/admin')
            ->assertRedirect('/admin/news');

        $this->actingAs($this->staff('custom', ['spa_bookings.view']))->get('/admin')
            ->assertRedirect('/admin/spa/bookings');

        // No permission at all: friendly 403 instead of a redirect loop
        $this->actingAs($this->staff('custom', []))->get('/admin')
            ->assertForbidden()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Forbidden')
                ->where('home', null)
                ->where('message', fn ($message) => str_contains($message, 'no admin sections')));
    }

    public function test_dashboard_hides_data_the_role_cannot_see(): void
    {
        Booking::factory()->create();
        ContactRequest::create(['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Hi']);

        $this->actingAs($this->staff('custom', ['dashboard.view', 'bookings.view']))->get('/admin')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('recent_bookings', 1)
                ->has('recent_contacts', 0)
                ->where('stats.unread_contacts', null));
    }

    public function test_login_lets_any_staff_role_in_and_lands_on_an_allowed_page(): void
    {
        $receptionist = $this->staff('receptionist');
        $this->post('/login', ['email' => $receptionist->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($receptionist);
        $this->post('/logout');

        $editor = $this->staff('custom', ['news.manage']);
        $this->post('/login', ['email' => $editor->email, 'password' => 'password'])->assertRedirect('/admin/news');
        $this->assertAuthenticatedAs($editor);
        $this->post('/logout');

        $outsider = $this->nonAdmin();
        $this->post('/login', ['email' => $outsider->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ----------------------------------------------------------------- shared props / menu

    public function test_role_and_permissions_are_shared_with_the_frontend(): void
    {
        $receptionist = $this->staff('receptionist');

        $this->actingAs($receptionist)->get('/admin/bookings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.user.role', 'receptionist')
                ->where('auth.user.role_label', 'Receptionist')
                ->where('auth.user.is_admin', false)
                ->where('auth.user.permissions', $receptionist->permissionList())
                ->where('auth.user.permissions', fn ($permissions) => collect($permissions)->contains('bookings.manage')
                    && ! collect($permissions)->contains('settings.manage')));

        $this->actingAs($this->staff('legacy'))->get('/admin/settings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.user.role', 'admin')
                ->where('auth.user.is_admin', true)
                ->has('auth.user.permissions', count(Permissions::all())));
    }

    public function test_every_admin_route_except_the_dashboard_requires_a_known_permission(): void
    {
        $known = Permissions::all();
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $name = (string) $route->getName();

            if (! str_starts_with($route->uri(), 'admin')) {
                continue;
            }

            $abilities = collect($route->gatherMiddleware())
                ->filter(fn ($middleware) => is_string($middleware) && str_starts_with($middleware, 'can:'))
                ->map(fn ($middleware) => substr($middleware, 4));

            if ($name === 'admin.dashboard') {
                $this->assertTrue($abilities->isEmpty());

                continue;
            }

            $this->assertNotEmpty($abilities->all(), "Admin route [{$route->uri()}] has no can: permission.");

            foreach ($abilities as $ability) {
                $this->assertContains($ability, $known, "Route [{$route->uri()}] uses unknown permission [{$ability}].");
            }

            $checked++;
        }

        $this->assertGreaterThan(100, $checked);
    }

    public function test_admin_menu_items_use_the_permission_of_their_route(): void
    {
        $layout = file_get_contents(resource_path('js/Pages/Admin/Layout.vue'));
        preg_match_all("/route: '([a-z0-9.\-]+)', can: '([a-z_.]+)'/", $layout, $matches, PREG_SET_ORDER);

        $this->assertGreaterThanOrEqual(25, count($matches));

        foreach ($matches as [, $routeName, $permission]) {
            $this->assertTrue(Permissions::exists($permission), "Menu permission [{$permission}] is not in the catalogue.");

            $route = Route::getRoutes()->getByName($routeName);
            $this->assertNotNull($route, "Menu route [{$routeName}] is missing.");

            if ($routeName === 'admin.dashboard') {
                continue;
            }

            $this->assertContains("can:{$permission}", $route->gatherMiddleware(), "Menu item [{$routeName}] should require [{$permission}].");
        }
    }

    // ----------------------------------------------------------------- users admin

    public function test_admin_creates_staff_with_roles_and_specific_permissions(): void
    {
        $admin = $this->staff('admin');

        $this->actingAs($admin)->get('/admin/users/create')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Users/Form')
                ->has('roles', 4)
                ->where('roles.3.value', 'custom')
                ->where('roles.3.label', 'Specific user')
                ->has('modules')
                ->has('grantable', count(Permissions::all())));

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Rita', 'email' => 'rita@example.com', 'password' => 'password123', 'role' => 'receptionist',
        ])->assertRedirect('/admin/users')->assertSessionHasNoErrors();

        $rita = User::where('email', 'rita@example.com')->firstOrFail();
        $this->assertSame('receptionist', $rita->role);
        $this->assertFalse($rita->is_admin);
        $this->assertNull($rita->permissions);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Spa desk', 'email' => 'spa@example.com', 'password' => 'password123',
            'role' => 'custom', 'permissions' => ['spa_bookings.manage', 'gallery.manage'],
        ])->assertSessionHasNoErrors();

        $spa = User::where('email', 'spa@example.com')->firstOrFail();
        $this->assertSame('custom', $spa->role);
        $this->assertEqualsCanonicalizing(['spa_bookings.view', 'spa_bookings.manage', 'gallery.manage', 'media.upload'], $spa->permissions);

        $this->actingAs($admin)->get('/admin/users')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Users/Index')
                ->where('users', fn ($users) => collect($users)->firstWhere('email', 'spa@example.com')['role_label'] === 'Specific user'
                    && collect($users)->firstWhere('email', 'rita@example.com')['role_label'] === 'Receptionist'));
    }

    public function test_users_admin_validates_roles_and_permissions(): void
    {
        $admin = $this->staff('admin');
        $base = ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password123'];

        $this->actingAs($admin)->post('/admin/users', $base + ['role' => 'superuser'])->assertSessionHasErrors('role');
        $this->actingAs($admin)->post('/admin/users', $base + ['role' => 'custom', 'permissions' => []])->assertSessionHasErrors('permissions');
        $this->actingAs($admin)->post('/admin/users', $base + ['role' => 'custom', 'permissions' => ['bookings.view', 'rockets.launch']])
            ->assertSessionHasErrors('permissions.1');
        $this->actingAs($admin)->post('/admin/users', $base + ['role' => 'custom', 'permissions' => 'bookings.view'])->assertSessionHasErrors('permissions');

        $this->assertDatabaseMissing('users', ['email' => 'x@example.com']);
    }

    public function test_role_changes_keep_is_admin_in_sync_and_clear_custom_permissions(): void
    {
        $admin = $this->staff('admin');
        $user = $this->staff('custom', ['news.manage']);
        $payload = ['name' => $user->name, 'email' => $user->email];

        $this->actingAs($admin)->put("/admin/users/{$user->id}", $payload + ['role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->is_admin);
        $this->assertNull($user->fresh()->permissions);

        $this->actingAs($admin)->put("/admin/users/{$user->id}", $payload + ['role' => 'manager'])->assertSessionHasNoErrors();
        $this->assertSame('manager', $user->fresh()->role);
        $this->assertFalse($user->fresh()->is_admin);

        // "No access" keeps the account but removes the admin panel
        $this->actingAs($admin)->put("/admin/users/{$user->id}", $payload + ['role' => null])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->role);
        $this->assertFalse($user->fresh()->isStaff());

        // Legacy clients that only send is_admin still work
        $this->actingAs($admin)->put("/admin/users/{$user->id}", $payload + ['is_admin' => true])->assertSessionHasNoErrors();
        $this->assertSame('admin', $user->fresh()->role);
    }

    public function test_admins_cannot_lock_themselves_out_and_the_last_admin_is_protected(): void
    {
        $admin = $this->staff('admin');
        $payload = ['name' => 'Me', 'email' => $admin->email];

        // Own role is never changed (silently kept, like before)
        $this->actingAs($admin)->put("/admin/users/{$admin->id}", $payload + ['role' => 'receptionist'])->assertSessionHasNoErrors();
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->isAdmin());
        $this->assertSame('Me', $admin->fresh()->name);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->get("/admin/users/{$admin->id}/edit")->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('isSelf', true)->where('user.role', 'admin'));

        // With a second admin, one admin may demote the other...
        $second = $this->staff('admin');
        $this->actingAs($admin)->put("/admin/users/{$second->id}", ['name' => $second->name, 'email' => $second->email, 'role' => 'manager'])
            ->assertSessionHasNoErrors();
        $this->assertSame('manager', $second->fresh()->role);

        // ...and the remaining (last) admin can be neither demoted nor deleted by anyone else
        $userManager = $this->staff('custom', ['users.manage']);
        $this->actingAs($userManager)->put("/admin/users/{$admin->id}", $payload + ['role' => 'receptionist'])->assertForbidden();
        $this->actingAs($userManager)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->isAdmin());
        $this->assertSame(1, User::admins()->count());

        $this->actingAs($admin)->get('/admin/users')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('users', fn ($users) => collect($users)->firstWhere('id', $admin->id)['can_delete'] === false));
    }

    public function test_a_specific_user_with_users_manage_cannot_escalate(): void
    {
        $this->staff('admin');
        $hr = $this->staff('custom', ['users.manage', 'bookings.manage']);
        $base = ['name' => 'New', 'password' => 'password123'];

        $this->actingAs($hr)->post('/admin/users', $base + ['email' => 'a@example.com', 'role' => 'admin'])->assertSessionHasErrors('role');
        $this->actingAs($hr)->post('/admin/users', $base + ['email' => 'b@example.com', 'role' => 'manager'])->assertSessionHasErrors('role');
        $this->actingAs($hr)->post('/admin/users', $base + ['email' => 'c@example.com', 'role' => 'custom', 'permissions' => ['settings.manage']])
            ->assertSessionHasErrors('permissions');
        $this->assertDatabaseCount('users', 2);

        // Within their own permissions it works
        $this->actingAs($hr)->post('/admin/users', $base + ['email' => 'd@example.com', 'role' => 'custom', 'permissions' => ['bookings.view']])
            ->assertSessionHasNoErrors();
        $this->assertSame(['bookings.view'], User::where('email', 'd@example.com')->firstOrFail()->permissions);

        // They cannot raise their own access either
        $this->actingAs($hr)->put("/admin/users/{$hr->id}", ['name' => 'HR', 'email' => $hr->email, 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertSame('custom', $hr->fresh()->role);

        // ...nor edit someone with more permissions than they have
        $manager = $this->staff('manager');
        $this->actingAs($hr)->get("/admin/users/{$manager->id}/edit")->assertForbidden();
        $this->actingAs($hr)->delete("/admin/users/{$manager->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $manager->id]);
    }

    // ----------------------------------------------------------------- migration

    public function test_migration_turns_existing_admins_into_the_admin_role(): void
    {
        $migration = require database_path('migrations/2026_12_10_300000_add_role_and_permissions_to_users_table.php');

        $migration->down();

        $now = now();
        $rows = [
            ['name' => 'Old admin', 'email' => 'old-admin@example.com', 'password' => 'x', 'is_admin' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Old user', 'email' => 'old-user@example.com', 'password' => 'x', 'is_admin' => false, 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('users')->insert($rows);

        $migration->up();

        $this->assertSame('admin', DB::table('users')->where('email', 'old-admin@example.com')->value('role'));
        $this->assertNull(DB::table('users')->where('email', 'old-user@example.com')->value('role'));
        $this->assertTrue(User::where('email', 'old-admin@example.com')->first()->isAdmin());
        $this->assertFalse(User::where('email', 'old-user@example.com')->first()->isStaff());
    }
}
