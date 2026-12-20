<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class SpaService extends Model
{
    use HasFactory;
    use Translatable;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'duration_minutes',
        'price',
        'discounted_price',
        'category',
        'featured_image',
        'gallery_images',
        'max_guests',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'gallery_images' => 'array',
        'price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    protected array $translatable = [
        'name',
        'description',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(SpaBooking::class);
    }

    public function availability(): HasMany
    {
        return $this->hasMany(SpaAvailability::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(SpaBlockedDate::class);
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
     * Price charged per guest: the discounted price when one is set (and lower), otherwise the regular price.
     */
    public function getEffectivePriceAttribute(): float
    {
        $price = (float) $this->price;
        $discounted = $this->discounted_price === null ? null : (float) $this->discounted_price;

        return ($discounted !== null && $discounted > 0 && $discounted < $price) ? $discounted : $price;
    }

    public function priceFor(int $guests = 1): float
    {
        return round($this->effective_price * max(1, $guests), 2);
    }

    /**
     * End time ("H:i") of a treatment starting at $startTime.
     */
    public function endTimeFor(string $startTime): string
    {
        return Carbon::createFromFormat('H:i', substr($startTime, 0, 5))
            ->addMinutes(max(1, (int) $this->duration_minutes))
            ->format('H:i');
    }

    protected static function minutes(?string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', (string) $time) + [0, 0]);

        return $hours * 60 + $minutes;
    }

    /**
     * Why a booking cannot be made, or null when it can: 'closed' (outside opening hours / day off),
     * 'blocked' (blocked date) or 'full' (max concurrent bookings reached).
     */
    public function availabilityProblem($date, string $startTime, string $endTime, ?int $excludeBookingId = null): ?string
    {
        $date = Carbon::parse($date)->toDateString();
        $start = self::minutes($startTime);
        $end = self::minutes($endTime);

        if ($end <= $start) {
            return 'closed';
        }

        $availability = $this->availability()
            ->where('day_of_week', Carbon::parse($date)->dayOfWeek)
            ->where('is_available', true)
            ->get()
            ->first(fn (SpaAvailability $day) => self::minutes($day->open_time) <= $start && self::minutes($day->close_time) >= $end);

        if (! $availability) {
            return 'closed';
        }

        $isBlocked = SpaBlockedDate::query()
            ->where(fn ($query) => $query->where('spa_service_id', $this->id)->orWhereNull('spa_service_id'))
            ->whereDate('blocked_date', $date)
            ->exists();

        if ($isBlocked) {
            return 'blocked';
        }

        $overlapping = $this->bookings()
            ->whereDate('booking_date', $date)
            ->whereNotIn('status', SpaBooking::NON_OCCUPYING_STATUSES)
            ->when($excludeBookingId, fn ($query) => $query->whereKeyNot($excludeBookingId))
            ->get(['start_time', 'end_time'])
            ->map(fn ($booking) => [self::minutes($booking->start_time), self::minutes($booking->end_time)])
            ->filter(fn ($booking) => $booking[0] < $end && $booking[1] > $start);

        // Peak concurrency inside the requested range: check the start and every booking start within it
        $points = $overlapping->pluck(0)->filter(fn ($point) => $point > $start)->push($start)->unique();
        $peak = $points->map(fn ($point) => $overlapping->filter(fn ($b) => $b[0] <= $point && $b[1] > $point)->count())->max() ?? 0;

        return $peak < max(1, (int) $availability->max_concurrent_bookings) ? null : 'full';
    }

    public function isAvailable($date, $startTime, $endTime, ?int $excludeBookingId = null): bool
    {
        return $this->availabilityProblem($date, $startTime, $endTime, $excludeBookingId) === null;
    }
}
