<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_calendar_defaults_to_the_current_month_without_a_month_parameter(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(['name' => 'Tamu Bulan Ini', 'travel_date' => today()]);

        $this->actingAs($admin)->get(route('admin.calendar'))
            ->assertOk()
            ->assertSee(now()->translatedFormat('F Y'))
            ->assertSee('Tamu Bulan Ini')
            ->assertSee($booking->tour->name);
    }

    public function test_calendar_shows_the_requested_month(): void
    {
        $admin = User::factory()->admin()->create();
        $nextMonth = today()->addMonthNoOverflow()->startOfMonth();
        Booking::factory()->create(['name' => 'Tamu Bulan Depan', 'travel_date' => $nextMonth->copy()->addDays(10)]);

        $this->actingAs($admin)->get(route('admin.calendar', ['month' => $nextMonth->format('Y-m-d')]))
            ->assertOk()
            ->assertSee($nextMonth->translatedFormat('F Y'))
            ->assertSee('Tamu Bulan Depan');
    }

    public function test_calendar_falls_back_to_the_current_month_for_an_invalid_month_parameter(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.calendar', ['month' => 'bukan-tanggal']))
            ->assertOk()
            ->assertSee(now()->translatedFormat('F Y'));
    }

    public function test_calendar_renders_bookings_in_the_trailing_week_of_the_grid(): void
    {
        $admin = User::factory()->admin()->create();
        /** Hari terakhir grid: akhir pekan dari hari terakhir bulan berjalan. */
        $lastGridDay = today()->endOfMonth()->endOfWeek()->startOfDay();
        Booking::factory()->create(['name' => 'Tamu Pekan Terakhir', 'travel_date' => $lastGridDay]);

        $this->actingAs($admin)->get(route('admin.calendar'))
            ->assertOk()
            ->assertSee('Tamu Pekan Terakhir');
    }

    public function test_summary_counts_only_trips_inside_the_displayed_month(): void
    {
        $admin = User::factory()->admin()->create();
        /** September 2026 dimulai hari Selasa, jadi grid dipastikan meluap ke Agustus. */
        $this->travelTo('2026-09-15');
        $month = today()->startOfMonth();
        Booking::factory()->create(['travel_date' => $month->copy()->addDays(3), 'guests' => 4]);
        /** Tanggal luapan dari bulan sebelumnya tetap tampil di grid, tapi tidak dihitung. */
        Booking::factory()->create(['travel_date' => $month->copy()->startOfWeek(), 'guests' => 9]);

        $response = $this->actingAs($admin)->get(route('admin.calendar', ['month' => $month->format('Y-m-d')]))->assertOk();

        $this->assertSame(1, $response->viewData('stats')['trips']);
        $this->assertSame(4, $response->viewData('stats')['guests']);
    }

    public function test_calendar_can_be_filtered_by_tour_and_keeps_the_filter_when_changing_month(): void
    {
        $admin = User::factory()->admin()->create();
        $tour = Tour::factory()->create(['name' => 'Paket Disaring']);
        Booking::factory()->for($tour)->create(['name' => 'Tamu Paket Disaring', 'travel_date' => today()]);
        Booking::factory()->create(['name' => 'Tamu Paket Lain', 'travel_date' => today()]);

        $this->actingAs($admin)->get(route('admin.calendar', ['tour' => $tour->id]))
            ->assertOk()
            ->assertSee('Tamu Paket Disaring')
            ->assertDontSee('Tamu Paket Lain')
            ->assertSee(route('admin.calendar', ['month' => today()->startOfMonth()->addMonth()->format('Y-m-d'), 'tour' => $tour->id]));
    }

    public function test_day_cell_links_to_the_booking_list_when_a_day_has_more_than_three_trips(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->count(5)->create(['travel_date' => today()]);

        $this->actingAs($admin)->get(route('admin.calendar'))
            ->assertOk()
            ->assertSee('+2 trip lainnya')
            ->assertSee(route('admin.bookings.index', ['travel_date' => today()->toDateString()]));
    }

    public function test_calendar_shows_an_empty_state_when_no_trips_are_scheduled(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.calendar'))
            ->assertOk()
            ->assertSee('Belum ada trip terjadwal');
    }

    public function test_cancelled_bookings_are_hidden_from_the_calendar(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->create(['name' => 'Tamu Dibatalkan', 'travel_date' => today(), 'status' => 'cancelled']);

        $this->actingAs($admin)->get(route('admin.calendar'))
            ->assertOk()
            ->assertDontSee('Tamu Dibatalkan');
    }
}
