<?php

namespace App\Models;

use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Model;

class CelebrationContact extends Model
{
    use SerializesDatesWithOffset;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'event_date',
        'guests',
        'event_type',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'event_date' => 'date',
        'guests' => 'integer',
    ];
}
