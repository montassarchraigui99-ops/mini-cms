<?php

namespace App\Http\Requests;

use App\Models\ServiceRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreComplaintRequest extends FormRequest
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
            'request_id' => ['nullable', 'integer', Rule::exists('service_requests', 'id')],
            'subject' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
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

            $requestId = $this->integer('request_id');

            if ($requestId === null) {
                return;
            }

            $request = ServiceRequest::query()->find($requestId);

            if ($request !== null && $request->client_id !== $this->user()?->id) {
                $validator->errors()->add('request_id', 'Vous ne pouvez réclamer que sur vos propres demandes.');
            }
        }];
    }
}
