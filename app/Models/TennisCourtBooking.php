<?php

namespace App\Models;

use App\Models\Concerns\HasStatusTransitions;
use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TennisCourtBooking extends Model
{
    use HasFactory;
    use HasStatusTransitions;
    use SerializesDatesWithOffset;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    /**
     * Statuses that do not hold the court.
     */
    public const NON_OCCUPYING_STATUSES = [self::STATUS_CANCELLED, 'rejected'];

    /**
     * Allowed status changes. Re-activating a cancelled booking re-checks the slot.
     */
    public const TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED],
        self::STATUS_CONFIRMED => [self::STATUS_COMPLETED, self::STATUS_CANCELLED],
        self::STATUS_CANCELLED => [self::STATUS_PENDING, self::STATUS_CONFIRMED],
        self::STATUS_COMPLETED => [],
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'booking_date',
        'start_time',
        'end_time',
        'court_type',
        'court_number',
        'price_option',
        'units',
        'total_price',
        'players',
        'message',
        'status',
        'admin_notes',
        'locale',
        'is_read',
        'confirmed_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'is_read' => 'boolean',
        'confirmed_at' => 'datetime',
        'players' => 'integer',
        'court_number' => 'integer',
        'units' => 'integer',
        'total_price' => 'decimal:2',
    ];

    public static function statusOccupiesCourt(?string $status): bool
    {
        return ! in_array($status, self::NON_OCCUPYING_STATUSES, true);
    }

    /**
     * The court configuration (CourtSetting) this booking belongs to.
     */
    public function courtSetting(): ?CourtSetting
    {
        return CourtSetting::where('court_type', $this->court_type)
            ->where('court_number', $this->court_number)
            ->first();
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('booking_date', '>=', now()->toDateString());
    }

    public function getCourtTypeLabelAttribute(): string
    {
        return match($this->court_type) {
            'tennis' => 'Tennis Court',
            'basketball' => 'Basketball Court',
            'football' => 'Football Pitch',
            default => $this->court_type,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger',
            'completed' => 'secondary',
            default => 'secondary',
        };
    }
}
