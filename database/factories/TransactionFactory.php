<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Transaction;
use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'transaction_code' => 'TRX-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
            'type' => TransactionType::Payment,
            'method' => fake()->randomElement(['bank_transfer', 'cash', 'qris', 'other']),
            'amount' => fake()->numberBetween(1, 20) * 50000,
            'status' => TransactionStatus::Successful,
            'paid_at' => now(),
        ];
    }

    public function refund(): static
    {
        return $this->state(fn (): array => ['type' => TransactionType::Refund]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => ['status' => TransactionStatus::Pending]);
    }
}
