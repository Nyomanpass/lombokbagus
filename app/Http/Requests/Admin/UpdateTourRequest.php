<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateTourRequest extends StoreTourRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return parent::authorize();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['slug'] = ['required', 'string', 'max:150', Rule::unique('tours', 'slug')->ignore($this->route('tour'))];

        return $rules;
    }
}
