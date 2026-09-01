<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $successful = Transaction::query()->successful();
        $paymentsThisMonth = (clone $successful)->payments()->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $refundsThisMonth = (clone $successful)->refunds()->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');

        return view('admin.dashboard', [
            'stats' => [
                'newBookings' => Booking::query()->whereDate('created_at', today())->count(),
                'pendingBookings' => Booking::query()->whereIn('status', ['new', 'pending_payment'])->count(),
                'todayTrips' => Booking::query()->whereDate('travel_date', today())->whereNotIn('status', ['cancelled', 'rejected'])->count(),
                'todayGuests' => Booking::query()->whereDate('travel_date', today())->whereNotIn('status', ['cancelled', 'rejected'])->sum('guests'),
                'monthRevenue' => (int) $paymentsThisMonth - (int) $refundsThisMonth,
                'activeTours' => Tour::query()->where('is_active', true)->count(),
            ],
            'todayBookings' => Booking::query()->with('tour')->whereDate('travel_date', today())->orderBy('start_time')->get(),
            'recentBookings' => Booking::query()->with('tour')->latest()->limit(6)->get(),
            'notifications' => $request->user()->unreadNotifications()->limit(5)->get(),
        ]);
    }
}
