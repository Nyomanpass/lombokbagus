<?php

namespace App\Models;

use Database\Factories\TourScheduleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourSchedule extends Model
{
    /** @use HasFactory<TourScheduleFactory> */
    use HasFactory;

    protected $fillable = ['tour_id', 'scheduled_date', 'start_time', 'capacity', 'is_available', 'notes'];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date', 'start_time' => 'datetime:H:i', 'is_available' => 'boolean'];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
