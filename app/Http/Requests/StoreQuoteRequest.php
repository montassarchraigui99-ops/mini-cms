<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'price' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'available_from' => ['nullable', 'date', 'after_or_equal:today'],
            'valid_until' => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $availableFrom = Carbon::parse($this->input('available_from') ?: today()->toDateString());
            $validUntil = Carbon::parse($this->input('valid_until'));

            if ($validUntil->lessThan($availableFrom)) {
                $validator->errors()->add('valid_until', 'La date d’expiration doit être postérieure à la date de disponibilité.');
            }
        }];
    }
}
