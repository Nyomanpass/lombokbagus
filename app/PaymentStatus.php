<?php

namespace App;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case PartiallyPaid = 'partially_paid';
    case Paid = 'paid';
    case PartiallyRefunded = 'partially_refunded';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Dibayar',
            self::PartiallyPaid => 'Dibayar Sebagian',
            self::Paid => 'Lunas',
            self::PartiallyRefunded => 'Refund Sebagian',
            self::Refunded => 'Refund Penuh',
        };
    }

    /**
     * Kelas Tailwind untuk pil status, dipakai bersama kelas `.badge`.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Unpaid => 'bg-red-50 text-red-700 ring-red-600/15',
            self::PartiallyPaid => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Paid => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::PartiallyRefunded, self::Refunded => 'bg-slate-100 text-slate-600 ring-slate-500/15',
        };
    }
}
