<?php

namespace App\Livewire;

use App\Models\Tour;
use App\Services\BookingManager;
use Livewire\Attributes\On;
use Livewire\Component;

class BookingForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $travel_date = '';

    public int $guests = 2;

    public string $tour_id = '';

    public string $notes = '';

    public bool $submitted = false;

    public function mount(): void
    {
        $requestedTour = Tour::query()->where('is_active', true)->whereKey(request('tour'))->value('id');

        $this->tour_id = (string) ($requestedTour ?? Tour::where('is_featured', true)->value('id') ?? Tour::value('id') ?? '');

        if ($user = auth()->user()) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = (string) ($user->phone ?? '');
        }
    }

    /**
     * Dipicu tombol "Pesan paket ini" pada kartu paket di landing page.
     */
    #[On('select-tour')]
    public function selectTour(int $tourId): void
    {
        $this->tour_id = (string) (Tour::query()->where('is_active', true)->whereKey($tourId)->value('id') ?? $this->tour_id);
        $this->submitted = false;
    }

    public function submit(BookingManager $manager): mixed
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'tour_id' => ['required', 'exists:tours,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        [$booking, $token] = $manager->create($data, auth()->user());

        return redirect()->route('guest.bookings.show', ['token' => $token])
            ->with('success', "Booking {$booking->booking_code} berhasil dibuat. Tautan akses juga dikirim ke email Anda.");
    }

    public function render()
    {
        return view('livewire.booking-form', ['tours' => Tour::where('is_active', true)->orderByDesc('is_featured')->get()]);
    }
}
