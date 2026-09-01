<?php

namespace App\Services;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\BookingAccessToken;
use App\Models\BookingStatusHistory;
use App\Models\Tour;
use App\Models\User;
use App\Notifications\BookingCreatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class BookingManager
{
    /** @param array<string, mixed> $data */
    public function create(array $data, ?User $user = null): array
    {
        return DB::transaction(function () use ($data, $user): array {
            $tour = Tour::query()->where('is_active', true)->findOrFail($data['tour_id']);
            $token = Str::random(64);
            $unitPrice = (int) $tour->price;
            $total = $tour->pricing_type === 'per_group' ? $unitPrice : $unitPrice * (int) $data['guests'];

            $booking = Booking::create([
                ...$data,
                'user_id' => $user?->id,
                'booking_code' => $this->nextBookingCode(),
                'start_time' => $data['start_time'] ?? $tour->default_start_time?->format('H:i'),
                'unit_price' => $unitPrice,
                'total_amount' => $total,
                'status' => BookingStatus::New,
            ]);

            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'to_status' => BookingStatus::New->value,
                'notes' => 'Booking dibuat dari website.',
            ]);

            BookingAccessToken::create([
                'booking_id' => $booking->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addDays(30),
            ]);

            User::query()->where('is_admin', true)->each(
                fn (User $admin) => $admin->notify(new BookingCreatedNotification($booking)),
            );
            Notification::route('mail', $booking->email)->notify(new BookingCreatedNotification($booking, $token));

            return [$booking, $token];
        });
    }

    private function nextBookingCode(): string
    {
        $prefix = 'LB-'.now()->format('Ym').'-';
        $latest = Booking::query()->where('booking_code', 'like', $prefix.'%')->lockForUpdate()->max('booking_code');
        $sequence = $latest ? ((int) substr($latest, -4)) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
