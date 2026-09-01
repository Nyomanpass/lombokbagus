<?php

namespace App\Models;

use App\TransactionStatus;
use App\TransactionType;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    protected $fillable = ['booking_id', 'verified_by', 'transaction_code', 'type', 'method', 'amount', 'status', 'reference', 'notes', 'paid_at'];

    protected function casts(): array
    {
        return ['type' => TransactionType::class, 'status' => TransactionStatus::class, 'amount' => 'integer', 'paid_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where('status', TransactionStatus::Successful->value);
    }

    public function scopePayments(Builder $query): Builder
    {
        return $query->where('type', TransactionType::Payment->value);
    }

    public function scopeRefunds(Builder $query): Builder
    {
        return $query->where('type', TransactionType::Refund->value);
    }
}
