<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['tour_id', 'name', 'email', 'phone', 'travel_date', 'guests', 'notes', 'status'];

    protected function casts(): array
    {
        return ['travel_date' => 'date', 'guests' => 'integer'];
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
