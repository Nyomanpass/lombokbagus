<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'eyebrow', 'description', 'duration',
        'default_start_time', 'meeting_point', 'price', 'pricing_type',
        'minimum_guests', 'maximum_guests', 'daily_capacity', 'rating',
        'reviews_count', 'features', 'exclusions', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'exclusions' => 'array',
            'price' => 'integer',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'default_start_time' => 'datetime:H:i',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TourSchedule::class);
    }
}
