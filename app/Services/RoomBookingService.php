<?php

namespace App\Services;

use App\Mail\BookingCancelled;
use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Room reservations: availability re-checks under a row lock, status transitions and guest emails.
 */
class RoomBookingService
{
    /**
     * Lock the room row for the rest of the current transaction (SELECT ... FOR UPDATE on MySQL/Postgres;
     * on SQLite the IMMEDIATE transaction mode serialises writers instead).
     */
    public function lockRoom(?int $roomId, bool $activeOnly = false): Room
    {
        $room = Room::query()
            ->when($activeOnly, fn ($query) => $query->active())
            ->whereKey($roomId)
            ->lockForUpdate()
            ->first();

        if (! $room) {
            throw ValidationException::withMessages(['room_id' => 'The selected room is not available.']);
        }

        return $room->load('inventories');
    }

    /**
     * @throws ValidationException when fewer than $roomsCount rooms are free for the stay
     */
    public function assertAvailable(Room $room, $checkIn, $checkOut, int $roomsCount, ?int $excludeBookingId = null, string $field = 'rooms_count'): void
    {
        $available = $room->getAvailableUnits($checkIn, $checkOut, $excludeBookingId);

        if ($available >= max(1, $roomsCount)) {
            return;
        }

        throw ValidationException::withMessages([
            $field => $available > 0
                ? 'Only '.$available.' room(s) of this type are available for the selected dates.'
                : 'This room type is no longer available for the selected dates.',
        ]);
    }

    /**
     * Create a booking. Availability is (re-)checked inside the transaction after locking the room,
     * so two simultaneous requests for the last room cannot both succeed.
     */
    public function create(array $attributes, bool $activeRoomOnly = true, string $errorField = 'rooms_count'): Booking
    {
        return DB::transaction(function () use ($attributes, $activeRoomOnly, $errorField) {
            $room = $this->lockRoom((int) $attributes['room_id'], $activeRoomOnly);
            $roomsCount = max(1, (int) ($attributes['rooms_count'] ?? 1));

            $this->assertAvailable($room, $attributes['check_in'], $attributes['check_out'], $roomsCount, null, $errorField);

            $attributes['rooms_count'] = $roomsCount;

            if (! isset($attributes['total_price']) || $attributes['total_price'] === '') {
                $attributes['total_price'] = $room->priceFor($attributes['check_in'], $attributes['check_out'], $roomsCount);
            }

            $status = $attributes['status'] ?? Booking::STATUS_PENDING;
            $booking = new Booking($attributes);
            $booking->applyStatus($status);
            $booking->save();

            return $booking;
        });
    }

    /**
     * Change a booking's status following the transition rules. Moving a cancelled booking back to
     * pending/confirmed re-checks availability (the rooms may have been sold in the meantime).
     * Sends the matching guest email. Returns the previous status.
     */
    public function transition(Booking $booking, string $status, ?string $reason = null): string
    {
        $booking->ensureCanTransitionTo($status);
        $from = $booking->status;

        $reactivating = ! $booking->occupiesRooms() && Booking::statusOccupiesRooms($status);

        if ($reactivating) {
            DB::transaction(function () use ($booking, $status) {
                $room = $this->lockRoom($booking->room_id);
                $this->assertAvailable($room, $booking->check_in, $booking->check_out, (int) $booking->rooms_count, $booking->id, 'status');

                $booking->applyStatus($status);
                $booking->save();
            });
        } else {
            $booking->applyStatus($status, $reason);
            $booking->save();
        }

        $this->notifyStatusChange($booking, $from);

        return $from;
    }

    /**
     * Admin edit of an existing booking. Status changes go through the transition rules; changes to the
     * stay (room, dates, number of rooms) or re-activation re-check availability (excluding the booking
     * itself) and recompute the total price unless the admin entered a different price.
     */
    public function update(Booking $booking, array $data): Booking
    {
        $from = $booking->status;
        $status = $data['status'] ?? $from;
        unset($data['status']);

        if ($status !== $from) {
            $booking->ensureCanTransitionTo($status);
        }

        $originalPrice = $booking->getOriginal('total_price');
        $booking->fill($data);

        $checkIn = Carbon::parse($booking->check_in)->startOfDay();
        $checkOut = Carbon::parse($booking->check_out)->startOfDay();

        if ($checkOut->lte($checkIn)) {
            throw ValidationException::withMessages(['check_out' => 'The check-out date must be after the check-in date.']);
        }

        if ($checkIn->diffInDays($checkOut) > Room::MAX_QUERY_NIGHTS) {
            throw ValidationException::withMessages(['check_out' => 'The stay is too long.']);
        }

        $stayChanged = $booking->isDirty(['room_id', 'check_in', 'check_out', 'rooms_count']);
        $reactivating = ! Booking::statusOccupiesRooms($from) && Booking::statusOccupiesRooms($status);
        $priceOverridden = array_key_exists('total_price', $data)
            && $data['total_price'] !== null
            && $data['total_price'] !== ''
            && (float) $data['total_price'] !== (float) $originalPrice;

        DB::transaction(function () use ($booking, $status, $from, $stayChanged, $reactivating, $priceOverridden) {
            if ($stayChanged || $reactivating) {
                $room = $this->lockRoom($booking->room_id);

                if (Booking::statusOccupiesRooms($status)) {
                    $this->assertAvailable($room, $booking->check_in, $booking->check_out, max(1, (int) $booking->rooms_count), $booking->id);
                }

                if (! $priceOverridden) {
                    $booking->total_price = $room->priceFor($booking->check_in, $booking->check_out, max(1, (int) $booking->rooms_count));
                }
            }

            if ($status !== $from) {
                $booking->applyStatus($status, $status === Booking::STATUS_CANCELLED ? $booking->cancellation_reason : null);
            }

            $booking->save();
        });

        $this->notifyStatusChange($booking, $from);

        return $booking;
    }

    /**
     * Guest email for a status change (once per actual change).
     */
    public function notifyStatusChange(Booking $booking, string $from): void
    {
        if ($booking->status === $from || ! $booking->email) {
            return;
        }

        $booking->loadMissing(['room', 'roomUnit']);
        $locale = $booking->locale ?: 'en';

        if ($booking->status === Booking::STATUS_CONFIRMED) {
            NotificationService::notifyGuest($booking->email, new BookingConfirmed($booking, $locale));
        } elseif ($booking->status === Booking::STATUS_CANCELLED) {
            NotificationService::notifyGuest($booking->email, new BookingCancelled($booking, $locale));
        }
    }
}
