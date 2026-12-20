<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Room;
use App\Models\Setting;
use App\Services\SeoService;
use Carbon\Carbon;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $request = request();
        $adults = (int) $request->get('adults', 0);
        $children = (int) $request->get('children', 0);
        
        // Support both 'dates' range format and individual check_in/check_out params
        $checkIn = $request->get('check_in');
        $checkOut = $request->get('check_out');
        if (!$checkIn || !$checkOut) {
            [$checkIn, $checkOut] = $this->parseDateRange($request->get('dates'));
        }
        
        $totalGuests = $adults + $children;
        
        $query = Room::active()->orderBy('sort_order')->with(['media', 'units.availabilities']);
        
        if ($totalGuests > 0) {
            $query->where('max_guests', '>=', $totalGuests);
        }
        
        $rooms = $query->get();
        
        // Filter by availability. Malformed, past or over-long stays are ignored instead of
        // crashing (Carbon::parse) or looping over thousands of nights.
        if (! $this->isValidStay($checkIn, $checkOut)) {
            $checkIn = $checkOut = null;
        }

        if ($checkIn && $checkOut) {
            $rooms->load('inventories');
            $rooms = $rooms->filter(fn (Room $room) => $room->isAvailable($checkIn, $checkOut))->values();
        }
        
        $allRooms = Room::active()->orderBy('sort_order')->with('media')->get();
        
        $settings = Setting::all()->keyBy('key');
        $locale = app()->getLocale();
        
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));
        
        // Search parameters to pass to frontend
        $searchParams = [
            'adults' => $adults,
            'children' => $children,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'has_searched' => $totalGuests > 0 || ($checkIn && $checkOut),
            'total_results' => $rooms->count(),
            'total_rooms' => $allRooms->count(),
        ];

        $breadcrumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Rooms & Suites'],
        ];

        // Get the rooms page for featured image
        $page = Page::where('slug', 'rooms')->first();

        return Inertia::render('Rooms/Index', [
            'rooms' => $rooms,
            'searchParams' => $searchParams,
            'featuredImage' => $page?->featured_image,
            'seo' => $this->seoService->forPage('rooms'),
        ]);
    }

    public function show(Room $room)
    {
        $room->load('media');
        $settings = Setting::all()->keyBy('key');
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));
        $locale = app()->getLocale();

        $relatedRooms = Room::active()
            ->where('id', '!=', $room->id)
            ->limit(3)
            ->get();

        $breadcrumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Rooms & Suites', 'url' => route('rooms.index')],
            ['name' => $room->name],
        ];

        return Inertia::render('Rooms/Show', [
            'room' => $room,
            'relatedRooms' => $relatedRooms,
            'seo' => $this->seoService->forRoom($room),
        ]);
    }

    /**
     * A searchable stay: Y-m-d dates, check-in today or later, 1..MAX_STAY_NIGHTS nights.
     */
    private function isValidStay($checkIn, $checkOut): bool
    {
        if (! is_string($checkIn) || ! is_string($checkOut)) {
            return false;
        }

        try {
            $in = Carbon::createFromFormat('!Y-m-d', $checkIn) ?: null;
            $out = Carbon::createFromFormat('!Y-m-d', $checkOut) ?: null;
        } catch (\Throwable) {
            return false;
        }

        if (! $in || ! $out || $in->format('Y-m-d') !== $checkIn || $out->format('Y-m-d') !== $checkOut) {
            return false;
        }

        $nights = $in->diffInDays($out, false);

        return $in->gte(Carbon::today()) && $nights >= 1 && $nights <= Room::MAX_STAY_NIGHTS;
    }

    private function parseDateRange(?string $dates): array
    {
        if (!$dates || !str_contains($dates, ' - ')) {
            return [null, null];
        }

        [$checkIn, $checkOut] = array_map('trim', explode(' - ', $dates, 2));

        try {
            return [
                Carbon::createFromFormat('m/d/Y', $checkIn)->toDateString(),
                Carbon::createFromFormat('m/d/Y', $checkOut)->toDateString(),
            ];
        } catch (\Exception) {
            return [null, null];
        }
    }

    private function getSettingValue($settings, string $key, $default = '')
    {
        $setting = $settings->get($key);
        if (!$setting) return $default;
        
        $value = $setting->value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $default;
        }
        return $value ?? $default;
    }

}
