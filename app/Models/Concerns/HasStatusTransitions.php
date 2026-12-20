<?php

namespace App\Models\Concerns;

use Illuminate\Validation\ValidationException;

/**
 * Status state machine for reservation models. The using class defines
 * `public const TRANSITIONS = ['from' => ['to', ...], ...]`.
 */
trait HasStatusTransitions
{
    /**
     * @return array<int, string>
     */
    public function allowedTransitions(): array
    {
        return static::TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * @throws ValidationException when the move is not allowed
     */
    public function ensureCanTransitionTo(string $status): void
    {
        if ($this->canTransitionTo($status)) {
            return;
        }

        $label = fn (?string $value) => str_replace('_', ' ', (string) $value);

        throw ValidationException::withMessages([
            'status' => $this->status === $status
                ? sprintf('This booking is already %s.', $label($status))
                : sprintf('A %s booking cannot be changed to %s.', $label($this->status), $label($status)),
        ]);
    }

    /**
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        return array_keys(static::TRANSITIONS);
    }
}
