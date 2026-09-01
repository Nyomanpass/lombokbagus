<?php

namespace App;

enum TransactionType: string
{
    case Payment = 'payment';
    case Refund = 'refund';

    public function label(): string
    {
        return match ($this) {
            self::Payment => 'Pembayaran',
            self::Refund => 'Refund',
        };
    }

    /**
     * Tanda yang mendahului nominal pada daftar transaksi.
     */
    public function sign(): string
    {
        return $this === self::Refund ? '−' : '+';
    }

    public function amountClasses(): string
    {
        return $this === self::Refund ? 'text-red-600' : 'text-emerald-600';
    }
}
