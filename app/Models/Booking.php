<?php

namespace App\Models;

use App\BookingStatus;
use App\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'tour_id', 'booking_code', 'name', 'email', 'phone',
        'travel_date', 'start_time', 'guests', 'unit_price', 'discount',
        'additional_fee', 'total_amount', 'notes', 'admin_notes', 'status',
        'payment_status', 'pickup_location', 'confirmed_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'start_time' => 'datetime:H:i',
            'guests' => 'integer',
            'unit_price' => 'integer',
            'discount' => 'integer',
            'additional_fee' => 'integer',
            'total_amount' => 'integer',
            'status' => BookingStatus::class,
            'payment_status' => PaymentStatus::class,
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class);
    }

    public function accessToken(): HasOne
    {
        return $this->hasOne(BookingAccessToken::class);
    }

    public function getPaidAmountAttribute(): int
    {
        $payments = (int) $this->transactions()->successful()->payments()->sum('amount');
        $refunds = (int) $this->transactions()->successful()->refunds()->sum('amount');

        return max(0, $payments - $refunds);
    }

    public function getBalanceAttribute(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }
}
