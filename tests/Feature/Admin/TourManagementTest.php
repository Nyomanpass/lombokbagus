<?php

namespace Tests\Feature\Admin;

use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TourManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_tour_package(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.tours.store'), [
            'name' => 'Snorkeling Pagi', 'slug' => 'snorkeling-pagi', 'category' => 'Snorkeling',
            'description' => 'Trip privat bersama guide lokal.', 'duration' => '4 jam', 'price' => 750000,
            'pricing_type' => 'per_group', 'minimum_guests' => 1, 'maximum_guests' => 6,
            'daily_capacity' => 12, 'features' => "Boat\nGuide", 'is_active' => '1',
        ])->assertRedirect();

        $tour = Tour::query()->where('slug', 'snorkeling-pagi')->firstOrFail();
        $this->assertSame(['Boat', 'Guide'], $tour->features);
        $this->assertTrue($tour->is_active);
    }
}
