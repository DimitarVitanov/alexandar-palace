<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomPricing;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Room prices by date: a price calendar per room type. A date with its own price is charged
 * that price per night; every other date uses the room's standard rate (set on the room).
 */
class RoomPriceController extends Controller
{
    /**
     * Longest period that can be priced in one go (two years).
     */
    private const MAX_PERIOD_DAYS = 731;

    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();

        $rooms = Room::orderBy('sort_order')
            ->withCount(['pricing as upcoming_prices_count' => fn ($query) => $query->whereDate('date', '>=', $today)])
            ->get();

        $selectedRoom = $request->filled('room_id')
            ? $rooms->firstWhere('id', (int) $request->room_id)
            : $rooms->first();

        $start = $request->filled('start') && strtotime((string) $request->start)
            ? Carbon::parse($request->start)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $months = min(12, max(1, (int) $request->input('months', 3)));
        $end = $start->copy()->addMonths($months - 1)->endOfMonth();

        return Inertia::render('Admin/RoomPrices/Index', [
            'rooms' => $rooms->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'standard_rate' => $room->effective_price_per_night,
                'upcoming_prices_count' => $room->upcoming_prices_count,
            ]),
            'selectedRoomId' => $selectedRoom?->id,
            'calendar' => $selectedRoom
                ? array_values($selectedRoom->getPriceCalendar($start, $end))
                : [],
            'periods' => $selectedRoom ? $this->periods($selectedRoom, $today) : [],
            'range' => [
                'start' => $start->format('Y-m-d'),
                'months' => $months,
            ],
            'today' => $today,
        ]);
    }

    /**
     * Set one price for every date of a period (optionally only on some weekdays).
     */
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate($this->periodRules() + [
            'price' => 'required|numeric|gt:0|max:100000',
        ]);

        $dates = $this->dates($validated);
        $price = round((float) $validated['price'], 2);
        $now = now();

        DB::transaction(function () use ($room, $dates, $price, $now) {
            $this->deleteDates($room, $dates);

            foreach (array_chunk($dates, 200) as $chunk) {
                RoomPricing::insert(array_map(fn (string $date) => [
                    'room_id' => $room->id,
                    'date' => $date,
                    'price' => $price,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $chunk));
            }
        });

        return back()->with('success', 'Price saved for '.$this->nightsLabel(count($dates)).'.');
    }

    /**
     * Back to the standard rate for every date of a period (optionally only on some weekdays).
     */
    public function destroy(Request $request, Room $room)
    {
        $dates = $this->dates($request->validate($this->periodRules()));

        $removed = DB::transaction(fn () => $this->deleteDates($room, $dates));

        return back()->with('success', $removed
            ? 'Standard price restored for '.$this->nightsLabel($removed).'.'
            : 'These dates already use the standard price.');
    }

    private function periodRules(): array
    {
        return [
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'weekdays' => 'nullable|array',
            'weekdays.*' => 'integer|between:1,7',
        ];
    }

    /**
     * Every Y-m-d of the period, limited to the chosen ISO weekdays (1 = Monday ... 7 = Sunday).
     *
     * @return array<int, string>
     */
    private function dates(array $validated): array
    {
        $from = Carbon::createFromFormat('!Y-m-d', $validated['date_from']);
        $to = Carbon::createFromFormat('!Y-m-d', $validated['date_to']);

        if ($from->diffInDays($to) >= self::MAX_PERIOD_DAYS) {
            throw ValidationException::withMessages(['date_to' => 'A period can be at most two years long.']);
        }

        $weekdays = array_map('intval', $validated['weekdays'] ?? []);
        $dates = [];

        foreach (CarbonPeriod::create($from, $to) as $date) {
            if (! $weekdays || in_array($date->dayOfWeekIso, $weekdays, true)) {
                $dates[] = $date->format('Y-m-d');
            }
        }

        if (! $dates) {
            throw ValidationException::withMessages(['weekdays' => 'None of the selected days of the week fall inside this period.']);
        }

        return $dates;
    }

    /**
     * @param  array<int, string>  $dates  sorted Y-m-d dates
     */
    private function deleteDates(Room $room, array $dates): int
    {
        $wanted = array_flip($dates);

        $ids = $room->pricing()
            ->whereDate('date', '>=', $dates[0])
            ->whereDate('date', '<=', $dates[count($dates) - 1])
            ->get(['id', 'date'])
            ->filter(fn (RoomPricing $row) => isset($wanted[$row->date->format('Y-m-d')]))
            ->modelKeys();

        foreach (array_chunk($ids, 500) as $chunk) {
            RoomPricing::whereKey($chunk)->delete();
        }

        return count($ids);
    }

    /**
     * Upcoming prices grouped into runs of consecutive dates with the same price.
     *
     * @return array<int, array{date_from: string, date_to: string, price: float, nights: int}>
     */
    private function periods(Room $room, string $from): array
    {
        $periods = [];
        $current = null;

        $rows = $room->pricing()->whereDate('date', '>=', $from)->orderBy('date')->get(['date', 'price']);

        foreach ($rows as $row) {
            $date = $row->date->format('Y-m-d');
            $price = (float) $row->price;

            if ($current && $current['price'] === $price && Carbon::parse($current['date_to'])->addDay()->format('Y-m-d') === $date) {
                $current['date_to'] = $date;
                $current['nights']++;

                continue;
            }

            if ($current) {
                $periods[] = $current;
            }

            $current = ['date_from' => $date, 'date_to' => $date, 'price' => $price, 'nights' => 1];
        }

        if ($current) {
            $periods[] = $current;
        }

        return $periods;
    }

    private function nightsLabel(int $count): string
    {
        return $count.' '.($count === 1 ? 'date' : 'dates');
    }
}
