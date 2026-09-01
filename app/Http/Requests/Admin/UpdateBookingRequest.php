<?php

namespace App\Http\Requests\Admin;

use App\BookingStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'travel_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'discount' => ['required', 'integer', 'min:0'],
            'additional_fee' => ['required', 'integer', 'min:0'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
