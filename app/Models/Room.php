<?php

namespace App\Models;

use App\Traits\Translatable;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

class Room extends Model
{
    use HasFactory;
    use Translatable;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'short_description',
        'amenities',
        'price_per_night',
        'discounted_price',
        'quantity',
        'available_quantity',
        'max_guests',
        'bedrooms',
        'bathrooms',
        'square_meters',
        'featured_image',
        'gallery_images',
        'is_active',
        'is_featured',
        'sort_order',
        'total_units',
        'floor',
        'view_type',
        'bed_type',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'short_description' => 'array',
        'amenities' => 'array',
        'gallery_images' => 'array',
        'price_per_night' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'meta_keywords' => 'array',
    ];

    protected array $translatable = [
        'name',
        'description',
        'short_description',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(RoomBlockedDate::class);
    }

    public function pricing(): HasMany
    {
        return $this->hasMany(RoomPricing::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(RoomInventory::class);
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model')->orderBy('sort_order');
    }

    public function units(): HasMany
    {
        return $this->hasMany(RoomUnit::class);
    }

    public function activeUnits(): HasMany
    {
        return $this->hasMany(RoomUnit::class)->where('is_active', true);
    }

    /**
     * Get available room units for a date range
     */
    public function getAvailableRoomUnits(string $checkIn, string $checkOut): \Illuminate\Support\Collection
    {
        return $this->activeUnits()
            ->with(['availabilities', 'bookings' => function ($query) use ($checkIn, $checkOut) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            }])
            ->get()
            ->filter(function (RoomUnit $unit) use ($checkIn, $checkOut) {
                return $unit->isAvailableFor($checkIn, $checkOut);
            });
    }

    /**
     * Check if any room unit is available for the date range
     */
    public function hasAvailableUnit(string $checkIn, string $checkOut): bool
    {
        return $this->getAvailableRoomUnits($checkIn, $checkOut)->isNotEmpty();
    }

    /**
     * Get the best matching room unit for a booking.
     * Prioritizes units with shorter availability windows to preserve longer ones for bigger bookings.
     */
    public function getBestAvailableUnit(string $checkIn, string $checkOut): ?RoomUnit
    {
        $availableUnits = $this->getAvailableRoomUnits($checkIn, $checkOut);
        
        if ($availableUnits->isEmpty()) {
            return null;
        }
        
        // Sort by availability window length (shortest first)
        return $availableUnits->sortBy(function (RoomUnit $unit) use ($checkIn, $checkOut) {
            // Find the availability period that covers this booking
            $matchingAvailability = $unit->availabilities
                ->where('status', 'available')
                ->filter(function ($avail) use ($checkIn, $checkOut) {
                    $from = $avail->available_from->format('Y-m-d');
                    $to = $avail->available_to->format('Y-m-d');
                    return $from <= $checkIn && $to >= $checkOut;
                })
                ->first();
            
            if (!$matchingAvailability) {
                return PHP_INT_MAX;
            }
            
            // Calculate the length of the availability window in days
            return $matchingAvailability->available_from->diffInDays($matchingAvailability->available_to);
        })->first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Longest stay a guest can request online (also bounds the public availability endpoints).
     */
    public const MAX_STAY_NIGHTS = 60;

    /**
     * Hard upper bound for any availability computation (protects the per-night loops).
     */
    public const MAX_QUERY_NIGHTS = 400;

    /**
     * Base capacity: the number of rooms of this type, edited by the admin as "quantity".
     * total_units is a legacy column and is only read when quantity is missing.
     */
    public function getBaseCapacityAttribute(): int
    {
        $quantity = $this->getAttributeFromArray('quantity');

        if ($quantity !== null) {
            return max(0, (int) $quantity);
        }

        return max(0, (int) ($this->getAttributeFromArray('total_units') ?? 0));
    }

    /**
     * @deprecated use base_capacity
     */
    public function getFallbackCapacityAttribute(): int
    {
        return $this->base_capacity;
    }

    /**
     * Inventory periods ordered so that the one that should win comes first:
     * the most recently updated/created period overrides older overlapping ones.
     */
    protected function orderedInventoryPeriods(): Collection
    {
        $inventories = $this->relationLoaded('inventories')
            ? $this->inventories
            : $this->inventories()->get();

        return $inventories
            ->sortByDesc(fn (RoomInventory $inventory) => sprintf(
                '%s-%010d',
                optional($inventory->updated_at ?? $inventory->created_at)->format('YmdHis') ?? '00000000000000',
                $inventory->id
            ))
            ->values();
    }

    protected function capacityFromPeriods(string $dateStr, Collection $periods): int
    {
        $period = $periods->first(fn (RoomInventory $inventory) => $inventory->coversDate($dateStr));

        return $period ? max(0, (int) $period->quantity) : $this->base_capacity;
    }

    /**
     * Capacity (number of bookable rooms of this type) for a single date.
     * A date covered by an inventory period uses that period's quantity (the most recently
     * saved period wins when periods overlap, so admins can both raise and reduce capacity);
     * dates outside every period use the room's base quantity.
     */
    public function capacityOnDate($date): int
    {
        return $this->capacityFromPeriods(Carbon::parse($date)->format('Y-m-d'), $this->orderedInventoryPeriods());
    }

    /**
     * Blocked units per date: [Y-m-d => int|null] where null means the whole room type is blocked.
     * Rows without a room_id block every room type (hotel-wide closure).
     */
    protected function blockedUnitsByDate(Carbon $from, Carbon $to): array
    {
        $rows = RoomBlockedDate::query()
            ->where(fn ($query) => $query->where('room_id', $this->id)->orWhereNull('room_id'))
            ->whereDate('blocked_date', '>=', $from->toDateString())
            ->whereDate('blocked_date', '<=', $to->toDateString())
            ->get(['blocked_date', 'blocked_units']);

        $blocked = [];

        foreach ($rows as $row) {
            $date = Carbon::parse($row->blocked_date)->format('Y-m-d');

            if ($row->blocked_units === null || (array_key_exists($date, $blocked) && $blocked[$date] === null)) {
                $blocked[$date] = null;
            } else {
                $blocked[$date] = ($blocked[$date] ?? 0) + max(0, (int) $row->blocked_units);
            }
        }

        return $blocked;
    }

    protected function blockedOnDate(string $date, array $blocked, int $capacity): int
    {
        if (! array_key_exists($date, $blocked)) {
            return 0;
        }

        return $blocked[$date] === null ? $capacity : (int) $blocked[$date];
    }

    /**
     * Number of rooms already taken on a given night.
     */
    protected function bookedOnDate(string $date, $bookings): int
    {
        return (int) $bookings->sum(function ($booking) use ($date) {
            $start = Carbon::parse($booking->check_in)->format('Y-m-d');
            $end = Carbon::parse($booking->check_out)->format('Y-m-d');

            // A booking occupies rooms on nights from check_in up to (excluding) check_out
            return ($date >= $start && $date < $end) ? max(1, (int) $booking->rooms_count) : 0;
        });
    }

    /**
     * Bookings that hold rooms during [from, to).
     */
    protected function occupyingBookings(Carbon $from, Carbon $to, ?int $excludeBookingId = null): Collection
    {
        return $this->bookings()
            ->whereNotIn('status', Booking::NON_OCCUPYING_STATUSES)
            ->when($excludeBookingId, fn ($query) => $query->whereKeyNot($excludeBookingId))
            ->where('check_in', '<', $to)
            ->where('check_out', '>', $from)
            ->get(['id', 'check_in', 'check_out', 'rooms_count']);
    }

    /**
     * Get how many rooms of this type remain available across the whole stay.
     * $excludeBookingId lets an existing booking be re-checked without counting itself.
     */
    public function getAvailableUnits($checkIn, $checkOut, ?int $excludeBookingId = null): int
    {
        $checkInDate = Carbon::parse($checkIn)->startOfDay();
        $checkOutDate = Carbon::parse($checkOut)->startOfDay();

        if ($checkOutDate->lte($checkInDate) || $checkInDate->diffInDays($checkOutDate) > self::MAX_QUERY_NIGHTS) {
            return 0;
        }

        $lastNight = $checkOutDate->copy()->subDay();
        $bookings = $this->occupyingBookings($checkInDate, $checkOutDate, $excludeBookingId);
        $blocked = $this->blockedUnitsByDate($checkInDate, $lastNight);
        $periods = $this->orderedInventoryPeriods();

        $minAvailable = null;

        foreach (CarbonPeriod::create($checkInDate, $lastNight) as $night) {
            $dateStr = $night->format('Y-m-d');
            $capacity = $this->capacityFromPeriods($dateStr, $periods);
            $blockedUnits = $this->blockedOnDate($dateStr, $blocked, $capacity);
            $available = max(0, $capacity - $blockedUnits - $this->bookedOnDate($dateStr, $bookings));

            $minAvailable = $minAvailable === null ? $available : min($minAvailable, $available);

            if ($minAvailable === 0) {
                return 0;
            }
        }

        return $minAvailable ?? 0;
    }

    /**
     * Check if the requested number of rooms is available for the entire date range.
     */
    public function isAvailable($checkIn, $checkOut, int $roomsCount = 1, ?int $excludeBookingId = null): bool
    {
        return $this->getAvailableUnits($checkIn, $checkOut, $excludeBookingId) >= max(1, $roomsCount);
    }

    /**
     * Nightly rate actually charged: the discounted price when one is set (and lower), otherwise the regular price.
     */
    public function getEffectivePricePerNightAttribute(): float
    {
        $price = (float) $this->price_per_night;
        $discounted = $this->discounted_price === null ? null : (float) $this->discounted_price;

        return ($discounted !== null && $discounted > 0 && $discounted < $price) ? $discounted : $price;
    }

    /**
     * Prices set for specific dates (Admin -> Room prices) between two dates, inclusive:
     * [Y-m-d => float]. Dates that are missing use the standard rate.
     */
    public function datePrices($from, $to): array
    {
        $from = Carbon::parse($from)->format('Y-m-d');
        $to = Carbon::parse($to)->format('Y-m-d');

        if ($to < $from) {
            return [];
        }

        return $this->pricing()
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->get(['date', 'price'])
            ->mapWithKeys(fn (RoomPricing $row) => [$row->date->format('Y-m-d') => (float) $row->price])
            ->all();
    }

    /**
     * Rate of one room for every night of a stay: [Y-m-d => float], check-out day excluded.
     * A night with its own price uses it; every other night uses the standard rate
     * (the discounted price when one is set).
     */
    public function nightlyRates($checkIn, $checkOut): array
    {
        $checkInDate = Carbon::parse($checkIn)->startOfDay();
        $checkOutDate = Carbon::parse($checkOut)->startOfDay();

        if ($checkOutDate->lte($checkInDate) || $checkInDate->diffInDays($checkOutDate) > self::MAX_QUERY_NIGHTS) {
            return [];
        }

        $lastNight = $checkOutDate->copy()->subDay();
        $special = $this->datePrices($checkInDate, $lastNight);
        $standard = $this->effective_price_per_night;
        $rates = [];

        foreach (CarbonPeriod::create($checkInDate, $lastNight) as $night) {
            $date = $night->format('Y-m-d');
            $rates[$date] = $special[$date] ?? $standard;
        }

        return $rates;
    }

    /**
     * Total price for a stay: the sum of the nightly rates x rooms.
     */
    public function priceFor($checkIn, $checkOut, int $roomsCount = 1): float
    {
        return round(array_sum($this->nightlyRates($checkIn, $checkOut)) * max(1, $roomsCount), 2);
    }

    /**
     * Price summary of a stay for the booking forms.
     *
     * @return array{nights: int, rooms_count: int, total_price: float, rate_min: float|null, rate_max: float|null, standard_rate: float, nightly_rates: array<int, array{date: string, price: float}>}
     */
    public function quoteFor($checkIn, $checkOut, int $roomsCount = 1): array
    {
        $rates = $this->nightlyRates($checkIn, $checkOut);
        $roomsCount = max(1, $roomsCount);

        return [
            'nights' => count($rates),
            'rooms_count' => $roomsCount,
            'total_price' => round(array_sum($rates) * $roomsCount, 2),
            'rate_min' => $rates ? min($rates) : null,
            'rate_max' => $rates ? max($rates) : null,
            'standard_rate' => $this->effective_price_per_night,
            'nightly_rates' => collect($rates)
                ->map(fn (float $price, string $date) => ['date' => $date, 'price' => $price])
                ->values()
                ->all(),
        ];
    }

    /**
     * Per-date prices used by the admin price calendar.
     * Returns [ 'Y-m-d' => ['date','price','standard','special'] ]
     */
    public function getPriceCalendar($startDate, $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        if ($end->lt($start) || $start->diffInDays($end) > self::MAX_QUERY_NIGHTS) {
            return [];
        }

        $special = $this->datePrices($start, $end);
        $standard = $this->effective_price_per_night;
        $calendar = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $dateStr = $date->format('Y-m-d');

            $calendar[$dateStr] = [
                'date' => $dateStr,
                'price' => $special[$dateStr] ?? $standard,
                'standard' => $standard,
                'special' => array_key_exists($dateStr, $special),
            ];
        }

        return $calendar;
    }

    /**
     * Per-date availability used by the calendar views.
     * Returns [ 'Y-m-d' => ['capacity','booked','blocked','available','status'] ]
     * status: closed (no capacity) | full | high (>= 50% taken) | open
     */
    public function getAvailabilityCalendar($startDate, $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        if ($end->lt($start) || $start->diffInDays($end) > self::MAX_QUERY_NIGHTS) {
            return [];
        }

        $bookings = $this->occupyingBookings($start, $end->copy()->addDay());
        $blocked = $this->blockedUnitsByDate($start, $end);
        $periods = $this->orderedInventoryPeriods();

        $calendar = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $dateStr = $date->format('Y-m-d');
            $capacity = $this->capacityFromPeriods($dateStr, $periods);
            $blockedUnits = $this->blockedOnDate($dateStr, $blocked, $capacity);
            $booked = $this->bookedOnDate($dateStr, $bookings);
            $taken = min($capacity, $booked + $blockedUnits);
            $available = max(0, $capacity - $booked - $blockedUnits);

            if ($capacity === 0) {
                $status = 'closed';
            } elseif ($available === 0) {
                $status = 'full';
            } elseif ($taken / $capacity >= 0.5) {
                $status = 'high';
            } else {
                $status = 'open';
            }

            $calendar[$dateStr] = [
                'date' => $dateStr,
                'capacity' => $capacity,
                'booked' => $booked,
                'blocked' => $blockedUnits,
                'available' => $available,
                'status' => $status,
            ];
        }

        return $calendar;
    }

    /**
     * Get occupancy for each day in a date range (useful for calendar views).
     */
    public function getOccupancyByDate($startDate, $endDate): array
    {
        return collect($this->getAvailabilityCalendar($startDate, $endDate))
            ->map(fn ($day) => [
                'occupied' => $day['booked'],
                'available' => $day['available'],
                'total' => $day['capacity'],
            ])
            ->all();
    }
}
