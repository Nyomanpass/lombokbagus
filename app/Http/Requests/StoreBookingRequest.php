<?php

namespace App\Http\Requests;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'tour_id' => ['required', 'integer', 'exists:tours,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:100'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->hasAny(['tour_id', 'guests', 'travel_date'])) {
                return;
            }

            $tour = Tour::query()->where('is_active', true)->find($this->integer('tour_id'));
            if (! $tour) {
                $validator->errors()->add('tour_id', 'Paket wisata tidak tersedia.');

                return;
            }

            if ($this->integer('guests') < $tour->minimum_guests || $this->integer('guests') > $tour->maximum_guests) {
                $validator->errors()->add('guests', "Jumlah tamu untuk paket ini harus {$tour->minimum_guests}–{$tour->maximum_guests} orang.");
            }

            $reservedGuests = Booking::query()
                ->where('tour_id', $tour->id)
                ->whereDate('travel_date', $this->date('travel_date'))
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->sum('guests');
            if ($reservedGuests + $this->integer('guests') > $tour->daily_capacity) {
                $validator->errors()->add('travel_date', 'Kapasitas paket pada tanggal tersebut sudah tidak mencukupi.');
            }
        }];
    }
}
