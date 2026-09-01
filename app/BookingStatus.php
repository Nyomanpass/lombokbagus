<?php

namespace App;

enum BookingStatus: string
{
    case New = 'new';
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Menunggu Konfirmasi',
            self::PendingPayment => 'Menunggu Pembayaran',
            self::Confirmed => 'Terkonfirmasi',
            self::InProgress => 'Berjalan',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
            self::Rejected => 'Ditolak',
            self::NoShow => 'Tidak Hadir',
        };
    }

    /**
     * Kelas Tailwind untuk pil status, dipakai bersama kelas `.badge`.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-sky-50 text-sky-700 ring-sky-600/15',
            self::PendingPayment => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Confirmed => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::InProgress => 'bg-violet-50 text-violet-700 ring-violet-600/15',
            self::Completed => 'bg-slate-100 text-slate-600 ring-slate-500/15',
            self::Cancelled, self::Rejected, self::NoShow => 'bg-red-50 text-red-700 ring-red-600/15',
        };
    }

    /**
     * Ikon Font Awesome yang mendampingi label status.
     */
    public function icon(): string
    {
        return match ($this) {
            self::New => 'fa-regular fa-envelope-open',
            self::PendingPayment => 'fa-regular fa-clock',
            self::Confirmed => 'fa-solid fa-circle-check',
            self::InProgress => 'fa-solid fa-person-swimming',
            self::Completed => 'fa-solid fa-flag-checkered',
            self::Cancelled, self::Rejected, self::NoShow => 'fa-solid fa-circle-xmark',
        };
    }
}
