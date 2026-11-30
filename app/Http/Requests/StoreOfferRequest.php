<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfferRequest extends FormRequest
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
            'category_id' => ['required', 'integer', Rule::exists('service_categories', 'id')->where('is_active', true)],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'price_type' => ['required', Rule::in([Service::PRICE_FIXED, Service::PRICE_QUOTE])],
            'price_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'required_if:price_type,fixed'],
            'image' => ['nullable', 'image', 'max:'.config('servicehub.uploads.max_kb', 2048)],
            'status' => ['prohibited'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => null,
            'price_amount' => $this->input('price_type') === Service::PRICE_QUOTE ? null : $this->input('price_amount'),
        ]);
    }
}
