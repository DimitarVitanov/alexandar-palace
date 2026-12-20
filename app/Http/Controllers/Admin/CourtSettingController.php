<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourtSetting;
use App\Models\TennisCourtBooking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Courts offered on the public /activities page (tennis, basketball, football): names, time slots,
 * capacity, pricing options with time-of-day bands, blocked dates and visibility.
 */
class CourtSettingController extends Controller
{
    public function index()
    {
        $courts = CourtSetting::ordered()->get()->map(function (CourtSetting $court) {
            $bookings = TennisCourtBooking::where('court_type', $court->court_type)
                ->where('court_number', $court->court_number);

            return [
                ...$court->toArray(),
                'display_name' => $court->display_name,
                'bookings_count' => (clone $bookings)->count(),
                'upcoming_bookings_count' => (clone $bookings)
                    ->whereDate('booking_date', '>=', now()->toDateString())
                    ->whereNotIn('status', TennisCourtBooking::NON_OCCUPYING_STATUSES)
                    ->count(),
            ];
        });

        return Inertia::render('Admin/CourtSettings/Index', [
            'courts' => $courts,
            'courtTypes' => CourtSetting::COURT_TYPES,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/CourtSettings/Form', [
            'court' => null,
            'courtTypes' => CourtSetting::COURT_TYPES,
            'hasBookings' => false,
        ]);
    }

    public function store(Request $request)
    {
        $court = CourtSetting::create($this->validated($request));

        return redirect()->route('admin.court-settings.index')
            ->with('success', 'Court "'.$court->display_name.'" created.');
    }

    public function edit(CourtSetting $courtSetting)
    {
        return Inertia::render('Admin/CourtSettings/Form', [
            'court' => $courtSetting,
            'courtTypes' => CourtSetting::COURT_TYPES,
            'hasBookings' => $this->hasBookings($courtSetting),
        ]);
    }

    public function update(Request $request, CourtSetting $courtSetting)
    {
        $data = $this->validated($request, $courtSetting);

        $identityChanged = $data['court_type'] !== $courtSetting->court_type
            || (int) $data['court_number'] !== (int) $courtSetting->court_number;

        // Bookings reference a court by type + number; changing them would orphan existing bookings.
        if ($identityChanged && $this->hasBookings($courtSetting)) {
            throw ValidationException::withMessages([
                'court_number' => 'This court already has bookings, so its type and number cannot be changed. Create a new court instead.',
            ]);
        }

        $courtSetting->update($data);

        return redirect()->route('admin.court-settings.index')
            ->with('success', 'Court "'.$courtSetting->display_name.'" updated.');
    }

    public function destroy(CourtSetting $courtSetting)
    {
        $upcoming = TennisCourtBooking::where('court_type', $courtSetting->court_type)
            ->where('court_number', $courtSetting->court_number)
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->whereNotIn('status', TennisCourtBooking::NON_OCCUPYING_STATUSES)
            ->exists();

        if ($upcoming) {
            return back()->with('error', 'This court has upcoming bookings. Cancel them or deactivate the court instead of deleting it.');
        }

        $courtSetting->delete();

        return redirect()->route('admin.court-settings.index')
            ->with('success', 'Court deleted.');
    }

    protected function hasBookings(CourtSetting $court): bool
    {
        return TennisCourtBooking::where('court_type', $court->court_type)
            ->where('court_number', $court->court_number)
            ->exists();
    }

    /**
     * Validate and normalise the court form (sorted slots/dates, ordered price bands).
     */
    protected function validated(Request $request, ?CourtSetting $court = null): array
    {
        $data = $request->validate([
            'court_type' => ['required', Rule::in(CourtSetting::COURT_TYPES)],
            'court_number' => [
                'required', 'integer', 'min:1', 'max:999',
                Rule::unique('court_settings', 'court_number')
                    ->where('court_type', $request->input('court_type'))
                    ->ignore($court?->id),
            ],
            'name' => 'required|string|max:255',
            'name_translations' => 'nullable|array',
            'name_translations.en' => 'nullable|string|max:255',
            'name_translations.mk' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|string|max:255',
            'slot_duration' => 'required|integer|min:15|max:480',
            'available_slots' => 'required|array|min:1|max:96',
            'available_slots.*' => 'required|date_format:H:i|distinct',
            'capacity' => 'required|integer|min:1|max:50',
            'max_players' => 'required|integer|min:1|max:100',
            'price_options' => 'required|array|min:1|max:10',
            'price_options.*.key' => 'required|alpha_dash|max:50|distinct',
            'price_options.*.label' => 'nullable|array',
            'price_options.*.label.en' => 'nullable|string|max:255',
            'price_options.*.label.mk' => 'nullable|string|max:255',
            'price_options.*.units' => 'required|integer|min:1|lte:capacity',
            'price_options.*.bands' => 'required|array|min:1|max:24',
            'price_options.*.bands.*.until' => 'nullable|date_format:H:i',
            'price_options.*.bands.*.price' => 'required|numeric|min:0',
            'blocked_dates' => 'nullable|array|max:1000',
            'blocked_dates.*' => 'required|date_format:Y-m-d|distinct',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0|max:10000',
        ], [
            'price_options.*.units.lte' => 'An option cannot use more units than the court capacity.',
        ]);

        $slots = array_values(array_unique($data['available_slots']));
        sort($slots);
        $data['available_slots'] = $slots;

        $dates = array_values(array_unique($data['blocked_dates'] ?? []));
        sort($dates);
        $data['blocked_dates'] = $dates;

        $data['price_options'] = array_map(function (array $option, int $index) {
            $bands = array_values($option['bands']);
            $previous = -1;

            foreach ($bands as $i => $band) {
                $isLast = $i === count($bands) - 1;
                $until = $band['until'] ?? null;

                if ($isLast && $until !== null) {
                    throw ValidationException::withMessages([
                        "price_options.$index.bands.$i.until" => 'The last price band must be open-ended (leave "until" empty).',
                    ]);
                }

                if (! $isLast && $until === null) {
                    throw ValidationException::withMessages([
                        "price_options.$index.bands.$i.until" => 'Only the last price band can be open-ended.',
                    ]);
                }

                if ($until !== null) {
                    $minutes = CourtSetting::toMinutes($until);

                    if ($minutes <= $previous) {
                        throw ValidationException::withMessages([
                            "price_options.$index.bands.$i.until" => 'Price bands must be in increasing time order.',
                        ]);
                    }

                    $previous = $minutes;
                }
            }

            return [
                'key' => $option['key'],
                'label' => [
                    'en' => $option['label']['en'] ?? ucfirst($option['key']),
                    'mk' => $option['label']['mk'] ?? ($option['label']['en'] ?? ucfirst($option['key'])),
                ],
                'units' => (int) $option['units'],
                'bands' => array_map(fn ($band) => [
                    'until' => $band['until'] ?? null,
                    'price' => (float) $band['price'],
                ], $bands),
            ];
        }, array_values($data['price_options']), array_keys(array_values($data['price_options'])));

        // "from X / hour" shown on the public page and in the calendar
        $data['price_per_slot'] = collect($data['price_options'])->flatMap(fn ($o) => array_column($o['bands'], 'price'))->min();

        $data['name_translations'] = [
            'en' => $data['name_translations']['en'] ?? $data['name'],
            'mk' => $data['name_translations']['mk'] ?? ($data['name_translations']['en'] ?? $data['name']),
        ];

        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
