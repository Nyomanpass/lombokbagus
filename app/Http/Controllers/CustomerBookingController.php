<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Services\BookingManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerBookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()->with('tour')->latest()->paginate(10);

        return view('customer.bookings.index', [
            'bookings' => $bookings,
            'stats' => [
                'total' => $request->user()->bookings()->count(),
                'upcoming' => $request->user()->bookings()->whereDate('travel_date', '>=', today())->whereNotIn('status', ['cancelled', 'rejected'])->count(),
                'guests' => (int) $request->user()->bookings()->whereNotIn('status', ['cancelled', 'rejected'])->sum('guests'),
            ],
        ]);
    }

    public function store(StoreBookingRequest $request, BookingManager $manager): RedirectResponse
    {
        [$booking] = $manager->create($request->validated(), $request->user());

        return redirect()->route('customer.bookings.show', $booking)->with('success', 'Booking berhasil dibuat.');
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        return view('customer.bookings.show', ['booking' => $booking->load(['tour', 'transactions', 'statusHistories'])]);
    }
}
