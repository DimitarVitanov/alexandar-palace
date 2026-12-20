<?php

namespace App\Models;

use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpaBlockedDate extends Model
{
    use HasFactory;
    use SerializesDatesWithOffset;

    protected $fillable = [
        'spa_service_id',
        'blocked_date',
        'reason',
    ];

    protected $casts = [
        'blocked_date' => 'date',
    ];

    public function spaService(): BelongsTo
    {
        return $this->belongsTo(SpaService::class);
    }
}
