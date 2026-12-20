<?php

namespace App\Models\Concerns;

use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Serialize dates as ISO-8601 in the app timezone with its offset (2026-06-12T00:00:00+02:00)
 * instead of Laravel's UTC default (2026-06-11T22:00:00.000000Z). With the Europe/Skopje
 * timezone the UTC form puts date-only values (check-in, booking date) on the previous day
 * for any code that reads the first 10 characters; the instant itself is unchanged.
 */
trait SerializesDatesWithOffset
{
    protected function serializeDate(DateTimeInterface $date): string
    {
        return Carbon::instance($date)->setTimezone(config('app.timezone'))->toIso8601String();
    }
}
