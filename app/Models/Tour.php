<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = ['name', 'slug', 'eyebrow', 'description', 'duration', 'price', 'rating', 'reviews_count', 'features', 'is_featured'];

    protected function casts(): array
    {
        return ['features' => 'array', 'price' => 'integer', 'rating' => 'decimal:1', 'is_featured' => 'boolean'];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
