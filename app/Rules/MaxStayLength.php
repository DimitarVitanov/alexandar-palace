<?php

namespace App\Rules;

use App\Models\Room;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

/**
 * The check-out date may be at most $maxNights nights after the check-in date.
 */
class MaxStayLength implements DataAwareRule, ValidationRule
{
    protected array $data = [];

    public function __construct(
        protected string $checkInField = 'check_in',
        protected int $maxNights = Room::MAX_STAY_NIGHTS,
    ) {}

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $checkIn = Arr::get($this->data, $this->checkInField);

        try {
            $nights = Carbon::parse($checkIn)->startOfDay()->diffInDays(Carbon::parse($value)->startOfDay(), false);
        } catch (\Throwable) {
            return; // the date rules report malformed dates
        }

        if ($nights > $this->maxNights) {
            $fail("The stay can be at most {$this->maxNights} nights.");
        }
    }
}
