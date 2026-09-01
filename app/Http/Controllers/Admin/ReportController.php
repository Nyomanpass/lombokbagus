<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\TransactionType;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Label metode pembayaran, dipakai halaman laporan maupun berkas ekspor.
     *
     * @var array<string, string>
     */
    public const METHOD_LABELS = [
        'bank_transfer' => 'Transfer bank',
        'cash' => 'Tunai',
        'qris' => 'QRIS',
        'other' => 'Lainnya',
    ];

    public function index(Request $request): View
    {
        ['from' => $from, 'to' => $to, 'method' => $method] = $this->filters($request);

        $payments = (int) $this->baseQuery($from, $to, $method)->payments()->sum('amount');
        $refunds = (int) $this->baseQuery($from, $to, $method)->refunds()->sum('amount');

        return view('admin.reports', [
            'transactions' => $this->baseQuery($from, $to, $method)->with('booking.tour')->latest('paid_at')->paginate(20)->withQueryString(),
            'payments' => $payments,
            'refunds' => $refunds,
            'from' => $from,
            'to' => $to,
            'method' => $method,
            'perMethod' => $this->baseQuery($from, $to, $method)
                ->selectRaw('method, COUNT(*) as transactions_count, SUM(CASE WHEN type = ? THEN -amount ELSE amount END) as net_amount', [TransactionType::Refund->value])
                ->groupBy('method')
                ->orderByDesc('net_amount')
                ->get(),
        ]);
    }

    /**
     * Unduh laporan sebagai CSV (UTF-8 dengan BOM) yang langsung terbaca di Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        ['from' => $from, 'to' => $to, 'method' => $method] = $this->filters($request);

        $filename = sprintf('laporan-transaksi-%s-sd-%s.csv', $from->format('Y-m-d'), $to->format('Y-m-d'));

        return response()->streamDownload(function () use ($from, $to, $method): void {
            $handle = fopen('php://output', 'wb');

            /** BOM agar Excel mengenali berkas sebagai UTF-8, bukan ANSI. */
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Kode Transaksi', 'Jenis', 'Metode', 'Kode Booking', 'Nama Tamu', 'Paket', 'Nominal', 'Referensi', 'Dicatat Oleh']);

            /**
             * Urutan `paid_at` + `id` bersifat unik, sehingga pemenggalan per 500 baris
             * tidak melewatkan atau menggandakan transaksi.
             */
            $this->baseQuery($from, $to, $method)
                ->with(['booking.tour', 'verifier'])
                ->orderBy('paid_at')->orderBy('id')
                ->chunk(500, function ($transactions) use ($handle): void {
                    foreach ($transactions as $transaction) {
                        fputcsv($handle, [
                            $transaction->paid_at->format('Y-m-d H:i:s'),
                            $transaction->transaction_code,
                            $transaction->type->label(),
                            self::METHOD_LABELS[$transaction->method] ?? $transaction->method,
                            $transaction->booking->booking_code,
                            $transaction->booking->name,
                            $transaction->booking->tour->name,
                            /** Refund ditulis negatif agar kolom ini bisa langsung dijumlahkan di Excel. */
                            $transaction->type === TransactionType::Refund ? -$transaction->amount : $transaction->amount,
                            $transaction->reference,
                            $transaction->verifier?->name,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{from: Carbon, to: Carbon, method: string|null}
     */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'method' => ['nullable', 'in:'.implode(',', array_keys(self::METHOD_LABELS))],
        ]);

        return [
            'from' => isset($validated['from']) ? Carbon::parse($validated['from'])->startOfDay() : now()->startOfMonth(),
            'to' => isset($validated['to']) ? Carbon::parse($validated['to'])->endOfDay() : now()->endOfMonth(),
            'method' => $validated['method'] ?? null,
        ];
    }

    private function baseQuery(Carbon $from, Carbon $to, ?string $method): Builder
    {
        return Transaction::query()
            ->successful()
            ->whereBetween('paid_at', [$from, $to])
            ->when($method, fn (Builder $query, string $method) => $query->where('method', $method));
    }
}
