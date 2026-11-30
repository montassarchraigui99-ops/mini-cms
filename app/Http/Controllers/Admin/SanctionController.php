<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSanctionRequest;
use App\Models\Service;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class SanctionController extends Controller
{
    public function store(StoreSanctionRequest $request, User $supplier): RedirectResponse
    {
        abort_unless($supplier->isSupplier(), 404);
        $this->authorize('create', SupplierSanction::class);

        $validated = $request->validated();

        if ($validated['sanction_type'] === SupplierSanction::TYPE_REACTIVATION) {
            SupplierSanction::query()
                ->where('supplier_id', $supplier->id)
                ->where('status', 'active')
                ->update(['status' => 'ended']);
        }

        SupplierSanction::query()->create([
            'supplier_id' => $supplier->id,
            'admin_id' => Auth::id(),
            'status' => $validated['sanction_type'] === SupplierSanction::TYPE_REACTIVATION ? 'ended' : 'active',
        ] + $validated);

        $profile = SupplierProfile::query()->where('user_id', $supplier->id)->firstOrFail();

        match ($validated['sanction_type']) {
            SupplierSanction::TYPE_SUSPENSION => $this->suspend($supplier, $profile, $validated['end_date'] ?? null),
            SupplierSanction::TYPE_BAN => $this->ban($supplier, $profile),
            SupplierSanction::TYPE_REACTIVATION => $this->reactivate($supplier, $profile),
            default => null,
        };

        return back()->with('success', 'La sanction a été appliquée.');
    }

    private function suspend(User $supplier, SupplierProfile $profile, ?string $endDate): void
    {
        $profile->update([
            'account_status' => SupplierProfile::STATUS_SUSPENDED,
            'suspension_reason' => 'Sanction administrative',
            'suspended_until' => $endDate === null ? null : Carbon::parse($endDate),
            'is_verified' => false,
        ]);

        $supplier->services()->where('status', Service::STATUS_APPROVED)->update([
            'status' => Service::STATUS_SUSPENDED,
        ]);
    }

    private function ban(User $supplier, SupplierProfile $profile): void
    {
        $supplier->update(['account_status' => User::STATUS_BANNED]);
        $profile->update([
            'account_status' => SupplierProfile::STATUS_BANNED,
            'banned_at' => now(),
            'is_verified' => false,
        ]);
    }

    private function reactivate(User $supplier, SupplierProfile $profile): void
    {
        $supplier->update(['account_status' => User::STATUS_ACTIVE]);
        $profile->update([
            'account_status' => SupplierProfile::STATUS_ACTIVE,
            'suspension_reason' => null,
            'suspended_until' => null,
            'banned_at' => null,
            'is_verified' => true,
        ]);
    }
}
