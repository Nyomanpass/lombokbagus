<?php

namespace Tests\Feature\Admin;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Tour;
use App\Models\Transaction;
use App\Models\User;
use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BookingPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_booking_list_shows_booking_and_payment_status(): void
    {
        $booking = Booking::factory()->create(['name' => 'Tamu Terdaftar']);

        $this->actingAs($this->admin())->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Tamu Terdaftar')
            ->assertSee($booking->tour->name)
            ->assertSee($booking->status->label())
            ->assertSee($booking->payment_status->label());
    }

    public function test_booking_list_filters_by_search_and_reports_empty_result(): void
    {
        Booking::factory()->create(['name' => 'Wayan Cocok']);
        Booking::factory()->create(['name' => 'Komang Lain']);

        $this->actingAs($this->admin())->get(route('admin.bookings.index', ['search' => 'Wayan']))
            ->assertOk()
            ->assertSee('Wayan Cocok')
            ->assertDontSee('Komang Lain');

        $this->actingAs($this->admin())->get(route('admin.bookings.index', ['search' => 'tidak-ada-sama-sekali']))
            ->assertOk()
            ->assertSee('Tidak ada booking yang cocok');
    }

    public function test_manual_booking_form_lists_active_tours_only(): void
    {
        $active = Tour::factory()->create(['name' => 'Paket Aktif', 'is_active' => true]);
        Tour::factory()->create(['name' => 'Paket Nonaktif', 'is_active' => false]);

        $this->actingAs($this->admin())->get(route('admin.bookings.create'))
            ->assertOk()
            ->assertSee($active->name)
            ->assertDontSee('Paket Nonaktif')
            ->assertSee('Data pelanggan');
    }

    public function test_booking_detail_shows_status_history_and_transactions(): void
    {
        $admin = $this->admin();
        $booking = Booking::factory()->create(['total_amount' => 1000000]);
        BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'changed_by' => $admin->id,
            'from_status' => BookingStatus::New->value,
            'to_status' => BookingStatus::Confirmed->value,
            'notes' => 'Sudah dihubungi lewat WhatsApp.',
        ]);
        Transaction::factory()->for($booking)->create([
            'type' => TransactionType::Payment,
            'status' => TransactionStatus::Successful,
            'method' => 'bank_transfer',
            'amount' => 400000,
        ]);

        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Riwayat status')
            ->assertSee('Sudah dihubungi lewat WhatsApp.')
            ->assertSee(BookingStatus::Confirmed->label())
            ->assertSee('Transfer bank')
            ->assertSee('Rp 400.000')
            ->assertSee('40% terbayar');
    }

    public function test_booking_detail_renders_when_status_history_has_no_previous_status(): void
    {
        $admin = $this->admin();
        $booking = Booking::factory()->create();
        BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'changed_by' => null,
            'from_status' => null,
            'to_status' => BookingStatus::New->value,
        ]);

        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Dibuat');
    }

    public function test_booking_detail_hides_cancel_action_for_cancelled_booking(): void
    {
        $admin = $this->admin();
        $open = Booking::factory()->create(['status' => BookingStatus::New]);
        $cancelled = Booking::factory()->create(['status' => BookingStatus::Cancelled]);

        $this->actingAs($admin)->get(route('admin.bookings.show', $open))
            ->assertOk()
            ->assertSee('Batalkan booking');

        $this->actingAs($admin)->get(route('admin.bookings.show', $cancelled))
            ->assertOk()
            ->assertDontSee('Batalkan booking');
    }

    public function test_admin_can_cancel_booking_from_detail_page(): void
    {
        $booking = Booking::factory()->create(['status' => BookingStatus::New]);

        $this->actingAs($this->admin())
            ->delete(route('admin.bookings.destroy', $booking))
            ->assertRedirect();

        $this->assertSame(BookingStatus::Cancelled, $booking->refresh()->status);
    }
}
