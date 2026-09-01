<?php

namespace App\Http\Controllers\Admin;

use App\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        /**
         * Parameter `month` opsional. `Request::date()` mengembalikan null saat parameter
         * kosong dan melempar exception saat formatnya tidak valid, jadi keduanya
         * dijatuhkan ke bulan berjalan supaya kalender tetap bisa dibuka.
         */
        $month = rescue(fn () => $request->date('month'), report: false)?->startOfMonth() ?? now()->startOfMonth();

        /** Grid selalu dimulai dari awal pekan dan berakhir di akhir pekan agar baris kalender penuh. */
        $gridStart = $month->copy()->startOfWeek();
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek();
        $tourId = $request->integer('tour') ?: null;

        $trips = Booking::query()->with('tour')
            ->whereBetween('travel_date', [$gridStart, $gridEnd])
            ->whereNotIn('status', [BookingStatus::Cancelled->value, BookingStatus::Rejected->value])
            ->when($tourId, fn ($query, int $tourId) => $query->where('tour_id', $tourId))
            ->orderBy('travel_date')->orderBy('start_time')
            ->get();

        /** Tanggal luapan dari bulan tetangga ikut tampil di grid, tapi tidak dihitung pada ringkasan. */
        $monthTrips = $trips->filter(fn (Booking $booking) => $booking->travel_date->isSameMonth($month));

        return view('admin.calendar', [
            'month' => $month,
            'gridStart' => $gridStart,
            'gridEnd' => $gridEnd,
            'bookings' => $trips->groupBy(fn (Booking $booking) => $booking->travel_date->toDateString()),
            'upcoming' => $trips->filter(fn (Booking $booking) => $booking->travel_date->gte(today()))->take(6),
            'legend' => $trips->pluck('status')->unique()->values(),
            'tours' => Tour::query()->orderBy('name')->get(['id', 'name']),
            'selectedTourId' => $tourId,
            'stats' => [
                'trips' => $monthTrips->count(),
                'guests' => (int) $monthTrips->sum('guests'),
                'pending' => $monthTrips->filter(fn (Booking $booking) => in_array($booking->status, [BookingStatus::New, BookingStatus::PendingPayment], true))->count(),
                'revenue' => (int) $monthTrips->sum('total_amount'),
            ],
        ]);
    }
}
