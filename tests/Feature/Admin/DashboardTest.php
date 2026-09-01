<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_displays_today_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(['name' => 'Tamu Hari Ini', 'travel_date' => today()]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertSee('Tamu Hari Ini')
            ->assertSee($booking->tour->name);
    }
}
