<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\BookingAccessToken;
use App\Services\BookingManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuestBookingController extends Controller
{
    public function store(StoreBookingRequest $request, BookingManager $manager): RedirectResponse
    {
        [$booking, $token] = $manager->create($request->validated(), $request->user());

        return redirect()->route('guest.bookings.show', ['token' => $token])
            ->with('success', "Booking {$booking->booking_code} berhasil dibuat. Tautan akses juga dikirim ke email Anda.");
    }

    public function show(string $token): View
    {
        $access = BookingAccessToken::query()
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->firstOrFail();
        $access->update(['last_used_at' => now()]);

        return view('guest.bookings.show', ['booking' => $access->booking->load(['tour', 'transactions', 'statusHistories'])]);
    }
}
