<?php

namespace App\Http\Controllers\Admin;

use App\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTourRequest;
use App\Http\Requests\Admin\UpdateTourRequest;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Tour::query()->withCount('bookings')->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%"));
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('is_active', $status === 'active');
        }

        return view('admin.tours.index', [
            'tours' => $query->paginate(12)->withQueryString(),
            'stats' => [
                'total' => Tour::query()->count(),
                'active' => Tour::query()->where('is_active', true)->count(),
                'featured' => Tour::query()->where('is_featured', true)->count(),
                'bookings' => Booking::query()->whereNotIn('status', [BookingStatus::Cancelled->value, BookingStatus::Rejected->value])->count(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.tours.form', ['tour' => new Tour]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourRequest $request): RedirectResponse
    {
        $tour = Tour::create($this->normalized($request->validated()));

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Paket wisata berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tour $tour): RedirectResponse
    {
        return redirect()->route('admin.tours.edit', $tour);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tour $tour): View
    {
        return view('admin.tours.form', ['tour' => $tour->loadCount('bookings')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourRequest $request, Tour $tour): RedirectResponse
    {
        $tour->update($this->normalized($request->validated()));

        return back()->with('success', 'Paket wisata berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tour $tour): RedirectResponse
    {
        if ($tour->bookings()->exists()) {
            $tour->update(['is_active' => false]);

            return back()->with('success', 'Paket dinonaktifkan karena sudah memiliki riwayat booking.');
        }

        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Paket wisata berhasil dihapus.');
    }

    /** @param array<string, mixed> $data */
    private function normalized(array $data): array
    {
        $data['features'] = collect(preg_split('/\r\n|\r|\n/', $data['features'] ?? ''))->filter()->values()->all();
        $data['exclusions'] = collect(preg_split('/\r\n|\r|\n/', $data['exclusions'] ?? ''))->filter()->values()->all();
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        return $data;
    }
}
