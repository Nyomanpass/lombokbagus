<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Transaction;
use App\Models\User;
use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_report_summarises_payments_refunds_and_net_income(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->create(['amount' => 900000, 'paid_at' => now()]);
        Transaction::factory()->for($booking)->refund()->create(['amount' => 250000, 'paid_at' => now()]);
        /** Transaksi gagal tidak boleh ikut dihitung. */
        Transaction::factory()->for($booking)->create(['amount' => 500000, 'status' => TransactionStatus::Failed, 'paid_at' => now()]);

        $response = $this->actingAs($this->admin())->get(route('admin.reports'))->assertOk();

        $this->assertSame(900000, $response->viewData('payments'));
        $this->assertSame(250000, $response->viewData('refunds'));
        $response->assertSee('Rp 650.000');
    }

    public function test_report_excludes_transactions_outside_the_selected_period(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-DALAM', 'paid_at' => now()->startOfMonth()->addDay()]);
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-LUAR', 'paid_at' => now()->subMonthNoOverflow()->startOfMonth()]);

        $this->actingAs($this->admin())->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('TRX-DALAM')
            ->assertDontSee('TRX-LUAR');
    }

    public function test_report_can_be_filtered_by_payment_method(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-QRIS', 'method' => 'qris', 'paid_at' => now()]);
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-TUNAI', 'method' => 'cash', 'paid_at' => now()]);

        $this->actingAs($this->admin())->get(route('admin.reports', ['method' => 'qris']))
            ->assertOk()
            ->assertSee('TRX-QRIS')
            ->assertDontSee('TRX-TUNAI');
    }

    public function test_report_rejects_an_end_date_before_the_start_date(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.reports', ['from' => '2026-09-10', 'to' => '2026-09-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_report_breaks_down_net_amount_per_payment_method(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->create(['method' => 'bank_transfer', 'amount' => 800000, 'paid_at' => now()]);
        Transaction::factory()->for($booking)->refund()->create(['method' => 'bank_transfer', 'amount' => 300000, 'paid_at' => now()]);
        Transaction::factory()->for($booking)->create(['method' => 'cash', 'amount' => 150000, 'paid_at' => now()]);

        $perMethod = $this->actingAs($this->admin())->get(route('admin.reports'))->assertOk()->viewData('perMethod');

        $this->assertSame(500000, (int) $perMethod->firstWhere('method', 'bank_transfer')->net_amount);
        $this->assertSame(150000, (int) $perMethod->firstWhere('method', 'cash')->net_amount);
    }

    public function test_export_downloads_a_csv_of_the_filtered_period(): void
    {
        $booking = Booking::factory()->create(['name' => 'Wayan Tamu']);
        Transaction::factory()->for($booking)->create([
            'transaction_code' => 'TRX-DIEKSPOR', 'method' => 'qris', 'amount' => 450000, 'paid_at' => now(),
        ]);
        Transaction::factory()->for($booking)->create([
            'transaction_code' => 'TRX-DILUAR', 'paid_at' => now()->subMonthNoOverflow()->startOfMonth(),
        ]);

        $response = $this->actingAs($this->admin())->get(route('admin.reports.export'))->assertOk();

        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('laporan-transaksi-', $response->headers->get('content-disposition'));

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Kode Transaksi', $csv);
        $this->assertStringContainsString('TRX-DIEKSPOR', $csv);
        $this->assertStringContainsString('Wayan Tamu', $csv);
        $this->assertStringContainsString($booking->tour->name, $csv);
        $this->assertStringNotContainsString('TRX-DILUAR', $csv);
    }

    public function test_export_writes_refunds_as_negative_amounts(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->refund()->create([
            'transaction_code' => 'TRX-REFUND', 'amount' => 175000, 'paid_at' => now(),
        ]);

        $csv = $this->actingAs($this->admin())->get(route('admin.reports.export'))->assertOk()->streamedContent();

        $this->assertStringContainsString('-175000', $csv);
        $this->assertStringContainsString(TransactionType::Refund->label(), $csv);
    }

    public function test_export_honours_the_method_filter(): void
    {
        $booking = Booking::factory()->create();
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-QRIS', 'method' => 'qris', 'paid_at' => now()]);
        Transaction::factory()->for($booking)->create(['transaction_code' => 'TRX-TUNAI', 'method' => 'cash', 'paid_at' => now()]);

        $csv = $this->actingAs($this->admin())->get(route('admin.reports.export', ['method' => 'qris']))->assertOk()->streamedContent();

        $this->assertStringContainsString('TRX-QRIS', $csv);
        $this->assertStringNotContainsString('TRX-TUNAI', $csv);
    }

    public function test_customer_cannot_export_the_report(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.reports.export'))->assertForbidden();
    }
}
