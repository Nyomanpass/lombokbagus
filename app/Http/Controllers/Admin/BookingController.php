<?php

namespace App\Http\Controllers\Admin;

use App\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\BookingAccessToken;
use App\Models\BookingStatusHistory;
use App\Models\Tour;
use App\Notifications\BookingStatusChangedNotification;
use App\Services\BookingManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Booking::query()->with('tour')->latest();
        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(fn ($query) => $query->where('booking_code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($date = $request->date('travel_date')) {
            $query->whereDate('travel_date', $date);
        }

        return view('admin.bookings.index', ['bookings' => $query->paginate(15)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.bookings.create', ['tours' => Tour::query()->where('is_active', true)->orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request, BookingManager $manager): RedirectResponse
    {
        [$booking] = $manager->create($request->validated());

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking manual berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', [
            'booking' => $booking->load(['tour', 'user', 'transactions.verifier', 'statusHistories.user']),
            'statuses' => BookingStatus::cases(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking): RedirectResponse
    {
        return redirect()->route('admin.bookings.show', $booking);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $data = $request->validated();
        $oldStatus = $booking->status;
        $data['total_amount'] = max(0, $booking->unit_price * ($booking->tour->pricing_type === 'per_group' ? 1 : $booking->guests) - $data['discount'] + $data['additional_fee']);
        if ($data['status'] === BookingStatus::Confirmed->value && ! $booking->confirmed_at) {
            $data['confirmed_at'] = now();
        }
        if ($data['status'] === BookingStatus::Completed->value && ! $booking->completed_at) {
            $data['completed_at'] = now();
        }
        $booking->update($data);

        if ($oldStatus !== $booking->status) {
            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'changed_by' => $request->user()->id,
                'from_status' => $oldStatus->value,
                'to_status' => $booking->status->value,
                'notes' => $data['admin_notes'] ?? null,
            ]);
            $url = $booking->user_id ? route('customer.bookings.show', $booking) : $this->freshGuestUrl($booking);
            Notification::route('mail', $booking->email)->notify(new BookingStatusChangedNotification($booking, $url));
        }

        return back()->with('success', 'Booking berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => BookingStatus::Cancelled]);

        return back()->with('success', 'Booking telah dibatalkan.');
    }

    private function freshGuestUrl(Booking $booking): string
    {
        $token = Str::random(64);
        BookingAccessToken::updateOrCreate(
            ['booking_id' => $booking->id],
            ['token_hash' => hash('sha256', $token), 'expires_at' => now()->addDays(30)],
        );

        return route('guest.bookings.show', ['token' => $token]);
    }
}
