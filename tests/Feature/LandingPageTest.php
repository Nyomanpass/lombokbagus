<?php

namespace Tests\Feature;

use App\Livewire\BookingForm;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_sees_package_menu_and_login_link(): void
    {
        $tour = Tour::factory()->create(['is_active' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Paket wisata')
            ->assertSee($tour->name)
            ->assertSee(route('login'))
            ->assertSee(route('register'));
    }

    public function test_authenticated_user_sees_account_menu_instead_of_login(): void
    {
        Tour::factory()->create(['is_active' => true]);
        $customer = User::factory()->create(['name' => 'Wayan Traveler']);

        $this->actingAs($customer)->get(route('home'))
            ->assertOk()
            ->assertSee('Booking saya')
            ->assertSee(route('customer.bookings.index'))
            ->assertDontSee(route('login'));
    }

    public function test_admin_sees_dashboard_shortcut_on_landing_page(): void
    {
        Tour::factory()->create(['is_active' => true]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'));
    }

    public function test_booking_form_preselects_tour_from_query_string(): void
    {
        Tour::factory()->create(['is_featured' => true, 'is_active' => true]);
        $requested = Tour::factory()->create(['is_featured' => false, 'is_active' => true]);

        Livewire::withQueryParams(['tour' => $requested->id])
            ->test(BookingForm::class)
            ->assertSet('tour_id', (string) $requested->id);
    }

    public function test_package_card_button_selects_tour_in_booking_form(): void
    {
        $featured = Tour::factory()->create(['is_featured' => true, 'is_active' => true]);
        $other = Tour::factory()->create(['is_featured' => false, 'is_active' => true]);

        Livewire::test(BookingForm::class)
            ->assertSet('tour_id', (string) $featured->id)
            ->dispatch('select-tour', tourId: $other->id)
            ->assertSet('tour_id', (string) $other->id);
    }

    public function test_booking_form_ignores_inactive_tour_selection(): void
    {
        $active = Tour::factory()->create(['is_featured' => true, 'is_active' => true]);
        $inactive = Tour::factory()->create(['is_active' => false]);

        Livewire::test(BookingForm::class)
            ->dispatch('select-tour', tourId: $inactive->id)
            ->assertSet('tour_id', (string) $active->id);
    }

    public function test_booking_form_prefills_contact_details_for_authenticated_user(): void
    {
        Tour::factory()->create(['is_active' => true]);
        $customer = User::factory()->create(['name' => 'Wayan Traveler', 'email' => 'wayan@example.com']);

        Livewire::actingAs($customer)
            ->test(BookingForm::class)
            ->assertSet('name', 'Wayan Traveler')
            ->assertSet('email', 'wayan@example.com');
    }
}
