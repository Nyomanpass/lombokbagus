<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TourPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_tour_list_summarises_the_catalogue(): void
    {
        Tour::factory()->create(['is_active' => true, 'is_featured' => true]);
        Tour::factory()->create(['is_active' => false]);
        Booking::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('admin.tours.index'))->assertOk();

        $stats = $response->viewData('stats');
        $this->assertSame(3, $stats['total']);
        $this->assertSame(1, $stats['featured']);
        $response->assertSee('Unggulan')->assertSee('Nonaktif');
    }

    public function test_tour_list_can_be_searched_and_filtered_by_availability(): void
    {
        Tour::factory()->create(['name' => 'Sunset Cruise', 'is_active' => true]);
        Tour::factory()->create(['name' => 'Morning Snorkel', 'is_active' => false]);

        $this->actingAs($this->admin())->get(route('admin.tours.index', ['search' => 'Sunset']))
            ->assertOk()
            ->assertSee('Sunset Cruise')
            ->assertDontSee('Morning Snorkel');

        $this->actingAs($this->admin())->get(route('admin.tours.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Morning Snorkel')
            ->assertDontSee('Sunset Cruise');

        $this->actingAs($this->admin())->get(route('admin.tours.index', ['search' => 'tidak-ada']))
            ->assertOk()
            ->assertSee('Tidak ada paket yang cocok');
    }

    public function test_create_form_renders_with_all_sections(): void
    {
        $this->actingAs($this->admin())->get(route('admin.tours.create'))
            ->assertOk()
            ->assertSee('Informasi paket')
            ->assertSee('Harga &amp; kapasitas', false)
            ->assertSee('Detail perjalanan')
            ->assertSee('Tampilan di website')
            ->assertSee('Tips mengisi')
            /** Slug mengikuti nama hanya pada paket baru. */
            ->assertSee('slugFollowsName: true', false);
    }

    public function test_edit_form_prefills_values_and_stops_following_the_name_for_the_slug(): void
    {
        $tour = Tour::factory()->create(['name' => 'Gili Sunset Trip', 'slug' => 'gili-sunset-trip', 'price' => 675000]);

        $this->actingAs($this->admin())->get(route('admin.tours.edit', $tour))
            ->assertOk()
            ->assertSee('slugFollowsName: false', false)
            ->assertSee('value="gili-sunset-trip"', false)
            ->assertSee('value="675000"', false);
    }

    public function test_edit_form_offers_permanent_delete_when_the_tour_has_no_bookings(): void
    {
        $tour = Tour::factory()->create();

        $this->actingAs($this->admin())->get(route('admin.tours.edit', $tour))
            ->assertOk()
            ->assertSee('Hapus paket')
            ->assertDontSee('Nonaktifkan paket');
    }

    public function test_edit_form_offers_deactivation_when_the_tour_has_bookings(): void
    {
        $tour = Tour::factory()->create();
        Booking::factory()->for($tour)->create();

        $this->actingAs($this->admin())->get(route('admin.tours.edit', $tour))
            ->assertOk()
            ->assertSee('Nonaktifkan paket')
            ->assertDontSee('Hapus permanen');
    }

    public function test_tour_without_bookings_is_deleted(): void
    {
        $tour = Tour::factory()->create();

        $this->actingAs($this->admin())->delete(route('admin.tours.destroy', $tour))->assertRedirect();

        $this->assertDatabaseMissing('tours', ['id' => $tour->id]);
    }

    public function test_tour_with_bookings_is_deactivated_instead_of_deleted(): void
    {
        $tour = Tour::factory()->create(['is_active' => true]);
        Booking::factory()->for($tour)->create();

        $this->actingAs($this->admin())->delete(route('admin.tours.destroy', $tour))->assertRedirect();

        $this->assertDatabaseHas('tours', ['id' => $tour->id]);
        $this->assertFalse($tour->refresh()->is_active);
    }
}
