<?php

namespace App\Http\Requests;

use App\Models\SupplierSanction;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreSanctionRequest extends FormRequest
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
            'sanction_type' => ['required', Rule::in([
                SupplierSanction::TYPE_WARNING,
                SupplierSanction::TYPE_SUSPENSION,
                SupplierSanction::TYPE_BAN,
                SupplierSanction::TYPE_REACTIVATION,
            ])],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if (! $validator->errors()->isNotEmpty()
                && $this->input('end_date') !== null
                && $this->date('end_date')->lessThan($this->date('start_date'))) {
                $validator->errors()->add('end_date', 'La date de fin doit être postérieure à la date de début.');
            }
        }];
    }
}
