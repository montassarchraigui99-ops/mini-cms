<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupplierProfileRequest extends FormRequest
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
            'business_name' => ['required', 'string', 'min:2', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'phone' => ['required', 'string', 'max:30'],
            'category_ids' => ['required', 'array', 'min:1', 'max:10'],
            'category_ids.*' => ['integer', Rule::exists('service_categories', 'id')->where('is_active', true)],
            'zone' => ['nullable', 'string', 'max:100'],
            'radius_km' => ['required', 'integer', 'min:1', 'max:'.config('servicehub.areas.max_radius_km', 50)],
            'verification_status' => ['prohibited'],
            'account_status' => ['prohibited'],
            'is_verified' => ['prohibited'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'verification_status' => null,
            'account_status' => null,
            'is_verified' => null,
        ]);
    }
}
