<?php

namespace Database\Factories;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\Tour;
use App\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(), 'booking_code' => fake()->unique()->bothify('LB-202609-####'),
            'name' => fake()->name(), 'email' => fake()->safeEmail(), 'phone' => fake()->phoneNumber(),
            'travel_date' => now()->addWeek()->toDateString(), 'guests' => 2, 'unit_price' => 500000,
            'total_amount' => 1000000, 'status' => BookingStatus::New, 'payment_status' => PaymentStatus::Unpaid,
        ];
    }
}
