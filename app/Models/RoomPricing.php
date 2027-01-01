<?php

namespace App\Models;

use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Nightly rate of a room type on one date (Admin -> Room prices). A date without a row
 * uses the room's standard rate. One row per room and date; the date is always stored
 * as Y-m-d so it compares the same way on SQLite and MySQL.
 */
class RoomPricing extends Model
{
    use HasFactory, SerializesDatesWithOffset;

    protected $table = 'room_pricing';

    protected $fillable = [
        'room_id',
        'date',
        'price',
        'available_units',
        'min_nights',
    ];

    protected $casts = [
        'date' => 'date',
        'price' => 'decimal:2',
    ];

    public function setDateAttribute($value): void
    {
        $this->attributes['date'] = Carbon::parse($value)->format('Y-m-d');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
