<?php

namespace App\Models;

use App\Models\Concerns\SerializesDatesWithOffset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory, SerializesDatesWithOffset;

    protected $fillable = [
        'name',
        'location',
        'photo',
        'comment',
        'rating',
        'date',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
        'rating' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('date', 'desc');
    }
}
