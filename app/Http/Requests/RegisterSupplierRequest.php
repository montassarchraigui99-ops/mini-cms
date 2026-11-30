<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterSupplierRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string', 'max:30'],
            'governorate' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'business_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:20'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', Rule::exists('service_categories', 'id')->where('is_active', true)],
            'zone' => ['nullable', 'string', 'max:100'],
            'radius_km' => ['required', 'integer', 'min:1', 'max:'.config('servicehub.areas.max_radius_km', 50)],
            'consent' => ['required', 'accepted'],
            'role' => ['prohibited'],
            'verification_status' => ['prohibited'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'role' => null,
            'account_status' => User::STATUS_ACTIVE,
            'verification_status' => null,
        ]);
    }
}
