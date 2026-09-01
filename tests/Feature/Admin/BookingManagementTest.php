<?php

namespace Tests\Feature\Admin;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_confirm_booking_and_record_payment(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(['total_amount' => 1000000]);

        $this->actingAs($admin)->put(route('admin.bookings.update', $booking), [
            'status' => BookingStatus::Confirmed->value, 'travel_date' => $booking->travel_date->toDateString(),
            'discount' => 0, 'additional_fee' => 0,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.transactions.store', $booking), [
            'type' => 'payment', 'method' => 'bank_transfer', 'amount' => 500000,
            'status' => 'successful', 'paid_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        $this->assertSame(BookingStatus::Confirmed, $booking->refresh()->status);
        $this->assertSame('partially_paid', $booking->payment_status->value);
        $this->assertDatabaseHas('transactions', ['booking_id' => $booking->id, 'amount' => 500000]);
    }
}
