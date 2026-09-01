<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\GuestBookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::post('/bookings', [GuestBookingController::class, 'store'])->middleware('throttle:10,1')->name('guest.bookings.store');
Route::get('/booking/{token}', [GuestBookingController::class, 'show'])->middleware('throttle:30,1')->name('guest.bookings.show');

Route::middleware('auth')->prefix('akun')->name('customer.')->group(function (): void {
    Route::get('/booking', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::post('/booking', [CustomerBookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('tours', TourController::class);
    Route::resource('bookings', AdminBookingController::class)->except('destroy');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/calendar', CalendarController::class)->name('calendar');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});
