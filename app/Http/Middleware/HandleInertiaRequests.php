<?php

namespace App\Http\Middleware;

use App\Models\Room;
use App\Models\Translation;
use App\Services\SiteSettings;
use App\Support\Design;
use App\Support\Locales;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'locale' => fn () => app()->getLocale(),
            'onlineBooking' => fn () => (bool) config('booking.online'),
            // Public design (config/designs.php); options are listed only in preview mode
            'design' => fn () => Design::payload(),
            // Admin-edited UI text, current language only (app.js merges it over messages.js)
            'dbTranslations' => fn () => Translation::payloadFor(),
            // Contact details, social links, opening hours, logos (Admin → Settings)
            'site' => fn () => app(SiteSettings::class)->publicPayload(),
            'flash' => fn () => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'seo' => fn () => [
                'site_name' => app(SiteSettings::class)->get('site_name', config('app.name')),
                'default_description' => app(SiteSettings::class)->get('default_meta_description', config('seo.default_description')),
                'default_image' => app(SiteSettings::class)->publicPayload()['default_og_image'] ?? null,
                'locale' => app()->getLocale(),
                'alternate_locales' => Locales::all(),
            ],
            // role + resolved permission keys drive the admin menu and useCan() (config/permissions.php)
            'auth' => fn () => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'is_admin' => $request->user()->isAdmin(),
                    'role' => $request->user()->effectiveRole(),
                    'role_label' => $request->user()->roleLabel(),
                    'permissions' => $request->user()->permissionList(),
                ] : null,
            ],
            'rooms' => fn () => Room::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug']),
        ];
    }
}
