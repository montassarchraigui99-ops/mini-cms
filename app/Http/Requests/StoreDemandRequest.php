<?php

namespace App\Http\Requests;

use App\Models\Service;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDemandRequest extends FormRequest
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
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->where('status', Service::STATUS_APPROVED)],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'desired_date' => ['nullable', 'date', 'after_or_equal:today'],
            'supplier_ids' => ['nullable', 'array', 'min:1', 'max:20'],
            'supplier_ids.*' => ['integer', Rule::exists('users', 'id')],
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

            $supplierIds = $this->collectSuppliers();

            if ($supplierIds->isEmpty()) {
                $validator->errors()->add('supplier_ids', 'Sélectionnez au moins un fournisseur disponible.');
            }

            $activeSuppliers = User::query()
                ->whereIn('id', $supplierIds->all())
                ->where('role', User::ROLE_SUPPLIER)
                ->where('account_status', User::STATUS_ACTIVE)
                ->whereHas('supplierProfile', fn ($query) => $query
                    ->where('verification_status', SupplierProfile::STATUS_APPROVED)
                    ->where('account_status', SupplierProfile::STATUS_ACTIVE))
                ->pluck('id');

            if ($activeSuppliers->count() !== $supplierIds->count()) {
                $validator->errors()->add('supplier_ids', 'Certains fournisseurs sélectionnés ne sont pas disponibles.');
            }

            $serviceId = $this->integer('service_id');

            if ($serviceId !== null) {
                $service = Service::query()->find($serviceId);

                if ($service !== null && ! $supplierIds->contains($service->supplier_id)) {
                    $validator->errors()->add('service_id', 'Le fournisseur du service sélectionné doit être destinataire de la demande.');
                }
            }
        }];
    }

    /**
     * @return Collection<int, int>
     */
    private function collectSuppliers(): Collection
    {
        $ids = collect($this->input('supplier_ids', []))
            ->map(fn ($id): int => (int) $id)
            ->filter();

        $serviceId = $this->integer('service_id');

        if ($serviceId !== null) {
            $service = Service::query()->find($serviceId);

            if ($service !== null) {
                $ids->push((int) $service->supplier_id);
            }
        }

        return $ids->unique()->values();
    }
}
