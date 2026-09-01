<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingAccessToken;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_with_register_and_guest_booking_links(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke')
            ->assertSee(route('register'))
            ->assertSee(route('home'));
    }

    public function test_register_page_renders_with_login_link(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun')
            ->assertSee(route('login'));
    }

    public function test_booking_list_shows_summary_and_status_badge(): void
    {
        $customer = User::factory()->create();
        $booking = Booking::factory()->for($customer)->create([
            'travel_date' => today()->addWeek(),
            'guests' => 4,
        ]);

        $this->actingAs($customer)->get(route('customer.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee($booking->tour->name)
            ->assertSee($booking->status->label())
            ->assertSee('trip mendatang');
    }

    public function test_empty_booking_list_invites_customer_to_browse_packages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('customer.bookings.index'))
            ->assertOk()
            ->assertSee('Belum ada booking')
            ->assertSee('Lihat paket wisata');
    }

    public function test_customer_cannot_open_another_customers_booking(): void
    {
        $booking = Booking::factory()->for(User::factory())->create();

        $this->actingAs(User::factory()->create())
            ->get(route('customer.bookings.show', $booking))
            ->assertNotFound();
    }

    public function test_guest_booking_page_offers_login_to_track_bookings(): void
    {
        $booking = Booking::factory()->create();
        $token = Str::random(48);
        BookingAccessToken::create([
            'booking_id' => $booking->id,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addDays(30),
        ]);

        $this->get(route('guest.bookings.show', ['token' => $token]))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee($booking->status->label())
            ->assertSee('Masuk ke akun');
    }
}
