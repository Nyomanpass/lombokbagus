<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Tour;
use App\Notifications\BookingCreatedNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_create_booking_with_price_snapshot_and_secure_access(): void
    {
        Notification::fake();
        $tour = Tour::factory()->create(['price' => 450000, 'pricing_type' => 'per_person']);

        $response = $this->post(route('guest.bookings.store'), [
            'tour_id' => $tour->id, 'name' => 'Made Traveler', 'email' => 'made@example.com',
            'phone' => '08123456789', 'travel_date' => now()->addDays(3)->toDateString(), 'guests' => 3,
        ]);

        $booking = Booking::query()->firstOrFail();
        $response->assertRedirect();
        $this->assertSame(1350000, $booking->total_amount);
        $this->assertNotNull($booking->booking_code);
        $this->assertDatabaseCount('booking_access_tokens', 1);
        Notification::assertSentOnDemand(BookingCreatedNotification::class);
    }

    public function test_booking_rejects_guest_count_outside_tour_limit(): void
    {
        $tour = Tour::factory()->create(['minimum_guests' => 2, 'maximum_guests' => 4]);

        $this->from(route('home'))->post(route('guest.bookings.store'), [
            'tour_id' => $tour->id, 'name' => 'Made', 'email' => 'made@example.com', 'phone' => '0812',
            'travel_date' => now()->addDay()->toDateString(), 'guests' => 5,
        ])->assertRedirect(route('home'))->assertSessionHasErrors('guests');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_date_when_daily_capacity_is_exceeded(): void
    {
        $travelDate = now()->addDays(5)->toDateString();
        $tour = Tour::factory()->create(['maximum_guests' => 10, 'daily_capacity' => 4]);
        Booking::factory()->for($tour)->create(['travel_date' => $travelDate, 'guests' => 3]);

        $this->from(route('home'))->post(route('guest.bookings.store'), [
            'tour_id' => $tour->id, 'name' => 'Komang', 'email' => 'komang@example.com', 'phone' => '0812',
            'travel_date' => $travelDate, 'guests' => 2,
        ])->assertRedirect(route('home'))->assertSessionHasErrors('travel_date');

        $this->assertDatabaseCount('bookings', 1);
    }
}
