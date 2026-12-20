<?php

namespace App\Models;

use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TennisBlockedDate extends Model
{
    use HasFactory, SerializesDatesWithOffset;

    protected $fillable = [
        'tennis_court_id',
        'blocked_date',
        'reason',
    ];

    protected $casts = [
        'blocked_date' => 'date',
    ];

    public function tennisCourt(): BelongsTo
    {
        return $this->belongsTo(TennisCourt::class);
    }
}
