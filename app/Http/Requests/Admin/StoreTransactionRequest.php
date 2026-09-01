<?php

namespace App\Http\Requests\Admin;

use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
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
            'type' => ['required', Rule::enum(TransactionType::class)],
            'method' => ['required', 'in:bank_transfer,cash,qris,other'],
            'amount' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(TransactionStatus::class)],
            'reference' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'paid_at' => ['required', 'date'],
        ];
    }
}
