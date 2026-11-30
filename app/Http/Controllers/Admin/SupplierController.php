<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerateSupplierRequest;
use App\Models\Service;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        return view('admin.suppliers.index', [
            'suppliers' => SupplierProfile::query()
                ->with(['user', 'user.supplierCategories'])
                ->latest()
                ->get(),
        ]);
    }

    public function moderate(ModerateSupplierRequest $request, User $supplier): RedirectResponse
    {
        abort_unless($supplier->isSupplier(), 404);
        $this->authorize('approve', $supplier);

        $profile = SupplierProfile::query()->where('user_id', $supplier->id)->firstOrFail();
        $decision = $request->validated('decision');
        $reason = $request->validated('reason');

        match ($decision) {
            'approved' => $this->approve($supplier, $profile),
            'rejected' => $this->reject($profile, (string) $reason),
            'suspended' => $this->suspend($supplier, $profile, (string) $reason, $request->validated('end_date')),
            'banned' => $this->ban($supplier, $profile, (string) $reason),
            'reactivated' => $this->reactivate($supplier, $profile),
        };

        $sanctionType = match ($decision) {
            'suspended' => SupplierSanction::TYPE_SUSPENSION,
            'banned' => SupplierSanction::TYPE_BAN,
            'reactivated' => SupplierSanction::TYPE_REACTIVATION,
            default => null,
        };

        if ($sanctionType !== null) {
            SupplierSanction::query()->create([
                'supplier_id' => $supplier->id,
                'admin_id' => Auth::id(),
                'sanction_type' => $sanctionType,
                'reason' => $reason ?? 'Réactivation du compte fournisseur.',
                'start_date' => today(),
                'end_date' => $decision === 'suspended' ? $request->validated('end_date') : null,
                'status' => 'active',
            ]);
        }

        if ($decision === 'reactivated') {
            SupplierSanction::query()
                ->where('supplier_id', $supplier->id)
                ->where('status', 'active')
                ->update(['status' => 'ended']);
        }

        return back()->with('success', 'La décision a été enregistrée.');
    }

    private function approve(User $supplier, SupplierProfile $profile): void
    {
        $supplier->update(['account_status' => User::STATUS_ACTIVE]);
        $profile->update([
            'verification_status' => SupplierProfile::STATUS_APPROVED,
            'account_status' => SupplierProfile::STATUS_ACTIVE,
            'is_verified' => true,
            'verification_notes' => null,
            'suspension_reason' => null,
            'suspended_until' => null,
            'banned_at' => null,
        ]);
    }

    private function reject(SupplierProfile $profile, string $reason): void
    {
        $profile->update([
            'verification_status' => SupplierProfile::STATUS_REJECTED,
            'is_verified' => false,
            'verification_notes' => $reason,
        ]);
    }

    private function suspend(User $supplier, SupplierProfile $profile, string $reason, ?string $endDate): void
    {
        $profile->update([
            'account_status' => SupplierProfile::STATUS_SUSPENDED,
            'suspension_reason' => $reason,
            'suspended_until' => $endDate === null ? null : Carbon::parse($endDate),
            'is_verified' => false,
        ]);

        $supplier->services()->where('status', Service::STATUS_APPROVED)->update([
            'status' => Service::STATUS_SUSPENDED,
        ]);
    }

    private function ban(User $supplier, SupplierProfile $profile, string $reason): void
    {
        $supplier->update(['account_status' => User::STATUS_BANNED]);
        $profile->update([
            'account_status' => SupplierProfile::STATUS_BANNED,
            'suspension_reason' => $reason,
            'banned_at' => now(),
            'is_verified' => false,
        ]);
    }

    private function reactivate(User $supplier, SupplierProfile $profile): void
    {
        $supplier->update(['account_status' => User::STATUS_ACTIVE]);
        $profile->update([
            'verification_status' => SupplierProfile::STATUS_APPROVED,
            'account_status' => SupplierProfile::STATUS_ACTIVE,
            'is_verified' => true,
            'suspension_reason' => null,
            'suspended_until' => null,
            'banned_at' => null,
        ]);
    }
}
