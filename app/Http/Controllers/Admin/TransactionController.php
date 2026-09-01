<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTransactionRequest;
use App\Models\Booking;
use App\Models\Transaction;
use App\PaymentStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking): void {
            Transaction::create([
                ...$request->validated(),
                'booking_id' => $booking->id,
                'verified_by' => $request->user()->id,
                'transaction_code' => 'TRX-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
            ]);
            $booking->refresh();
            $paid = $booking->paid_amount;
            $hasRefund = $booking->transactions()->successful()->refunds()->exists();
            $paymentStatus = match (true) {
                $paid <= 0 && $hasRefund => PaymentStatus::Refunded,
                $hasRefund => PaymentStatus::PartiallyRefunded,
                $paid <= 0 => PaymentStatus::Unpaid,
                $paid < $booking->total_amount => PaymentStatus::PartiallyPaid,
                default => PaymentStatus::Paid,
            };
            $booking->update(['payment_status' => $paymentStatus]);
        });

        return back()->with('success', 'Transaksi berhasil dicatat.');
    }
}
