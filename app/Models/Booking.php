<?php

namespace App\Models;

use App\Models\Concerns\HasStatusTransitions;
use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;
    use HasStatusTransitions;
    use SerializesDatesWithOffset;

    protected $fillable = [
        'booking_reference',
        'room_id',
        'room_unit_id',
        'rooms_count',
        'name',
        'last_name',
        'locale',
        'email',
        'phone',
        'passport_id',
        'check_in',
        'check_out',
        'adults',
        'children',
        'total_price',
        'deposit_amount',
        'notes',
        'special_requests',
        'status',
        'payment_status',
        'payment_method',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'rooms_count' => 'integer',
        'total_price' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_NO_SHOW = 'no_show';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PARTIAL = 'partial';
    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_REFUNDED = 'refunded';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_UNPAID,
        self::PAYMENT_PARTIAL,
        self::PAYMENT_PAID,
        self::PAYMENT_REFUNDED,
    ];

    public const PAYMENT_METHODS = ['cash', 'card', 'bank_transfer', 'online'];

    /**
     * Statuses that do not hold rooms (everything else counts against availability).
     */
    public const NON_OCCUPYING_STATUSES = [self::STATUS_CANCELLED, 'rejected', self::STATUS_NO_SHOW];

    /**
     * Allowed status changes. Re-activating a cancelled booking re-checks availability.
     */
    public const TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED],
        self::STATUS_CONFIRMED => [self::STATUS_CHECKED_IN, self::STATUS_CANCELLED, self::STATUS_NO_SHOW],
        self::STATUS_CHECKED_IN => [self::STATUS_CHECKED_OUT],
        self::STATUS_CHECKED_OUT => [],
        self::STATUS_CANCELLED => [self::STATUS_PENDING, self::STATUS_CONFIRMED],
        self::STATUS_NO_SHOW => [],
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->booking_reference)) {
                $booking->booking_reference = 'RES-' . strtoupper(Str::random(8));
            }
        });
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function roomUnit(): BelongsTo
    {
        return $this->belongsTo(RoomUnit::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('check_in', '>=', now()->toDateString())
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function scopeCurrentGuests($query)
    {
        return $query->whereDate('check_in', '<=', now()->toDateString())
            ->whereDate('check_out', '>=', now()->toDateString())
            ->where('status', self::STATUS_CHECKED_IN);
    }

    public function getNightsAttribute(): int
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    public static function statusOccupiesRooms(?string $status): bool
    {
        return ! in_array($status, self::NON_OCCUPYING_STATUSES, true);
    }

    public function occupiesRooms(): bool
    {
        return self::statusOccupiesRooms($this->status);
    }

    /**
     * Apply a status change (after the caller has verified it is allowed) together with its timestamps.
     */
    public function applyStatus(string $status, ?string $reason = null): void
    {
        $this->status = $status;

        if ($status === self::STATUS_CONFIRMED) {
            $this->confirmed_at = now();
        }

        if ($status === self::STATUS_CANCELLED) {
            $this->cancelled_at = now();
            $this->cancellation_reason = $reason;
        } elseif (in_array($status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)) {
            // Re-activated booking: clear the previous cancellation
            $this->cancelled_at = null;
            $this->cancellation_reason = null;
        }
    }

    public function confirm(): void
    {
        $this->ensureCanTransitionTo(self::STATUS_CONFIRMED);
        $this->applyStatus(self::STATUS_CONFIRMED);
        $this->save();
    }

    public function cancel($reason = null): void
    {
        $this->ensureCanTransitionTo(self::STATUS_CANCELLED);
        $this->applyStatus(self::STATUS_CANCELLED, $reason);
        $this->save();
    }

    public function checkIn(): void
    {
        $this->ensureCanTransitionTo(self::STATUS_CHECKED_IN);
        $this->applyStatus(self::STATUS_CHECKED_IN);
        $this->save();
    }

    public function checkOut(): void
    {
        $this->ensureCanTransitionTo(self::STATUS_CHECKED_OUT);
        $this->applyStatus(self::STATUS_CHECKED_OUT);
        $this->save();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_CONFIRMED => 'success',
            self::STATUS_CANCELLED => 'danger',
            self::STATUS_CHECKED_IN => 'info',
            self::STATUS_CHECKED_OUT => 'secondary',
            self::STATUS_NO_SHOW => 'dark',
            default => 'secondary',
        };
    }

    public function getPaymentBadgeAttribute(): string
    {
        return match($this->payment_status) {
            self::PAYMENT_UNPAID => 'danger',
            self::PAYMENT_PARTIAL => 'warning',
            self::PAYMENT_PAID => 'success',
            self::PAYMENT_REFUNDED => 'info',
            default => 'secondary',
        };
    }
}
