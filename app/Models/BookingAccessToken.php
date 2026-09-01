<?php

namespace App\Models;

use Database\Factories\BookingAccessTokenFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingAccessToken extends Model
{
    /** @use HasFactory<BookingAccessTokenFactory> */
    use HasFactory;

    protected $fillable = ['booking_id', 'token_hash', 'expires_at', 'last_used_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'last_used_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
