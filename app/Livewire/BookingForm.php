<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Tour;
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
        $this->tour_id = (string) (Tour::where('is_featured', true)->value('id') ?? Tour::value('id') ?? '');
    }

    public function submit(): void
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

        Booking::create($data);
        $this->submitted = true;
        $this->reset('name', 'email', 'phone', 'travel_date', 'notes');
        $this->guests = 2;
    }

    public function render()
    {
        return view('livewire.booking-form', ['tours' => Tour::orderByDesc('is_featured')->get()]);
    }
}
