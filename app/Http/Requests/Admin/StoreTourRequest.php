<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTourRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'unique:tours,slug'],
            'category' => ['required', 'string', 'max:100'],
            'eyebrow' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'string', 'max:100'],
            'default_start_time' => ['nullable', 'date_format:H:i'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'pricing_type' => ['required', 'in:per_person,per_group'],
            'minimum_guests' => ['required', 'integer', 'min:1'],
            'maximum_guests' => ['required', 'integer', 'gte:minimum_guests'],
            'daily_capacity' => ['required', 'integer', 'gte:maximum_guests'],
            'features' => ['nullable', 'string'],
            'exclusions' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
