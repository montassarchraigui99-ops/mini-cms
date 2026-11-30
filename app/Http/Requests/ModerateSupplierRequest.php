<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ModerateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approved', 'rejected', 'suspended', 'banned', 'reactivated'])],
            'reason' => ['nullable', 'string', 'min:10', 'max:2000', 'required_if:decision,rejected,suspended,banned'],
            'end_date' => ['nullable', 'date', 'after_or_equal:today', 'required_if:decision,suspended'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if (! in_array($this->input('decision'), ['rejected', 'suspended', 'banned'], true)) {
                $this->merge(['reason' => null]);
            }
        }];
    }
}
