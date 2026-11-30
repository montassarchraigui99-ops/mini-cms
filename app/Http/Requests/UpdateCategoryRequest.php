<?php

namespace App\Http\Requests;

use App\Models\ServiceCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
        /** @var ServiceCategory $category */
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('service_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'integer', Rule::exists('service_categories', 'id')->whereNot('id', $category->id)],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
