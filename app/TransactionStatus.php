<?php

namespace App;

enum TransactionStatus: string
{
    case Pending = 'pending';
    case Successful = 'successful';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Successful => 'Berhasil',
            self::Failed => 'Gagal',
        };
    }

    /**
     * Kelas Tailwind untuk pil status, dipakai bersama kelas `.badge`.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Successful => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Failed => 'bg-red-50 text-red-700 ring-red-600/15',
        };
    }
}
