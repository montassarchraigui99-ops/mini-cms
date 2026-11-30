<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerateServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()
                ->with(['supplier', 'category'])
                ->latest()
                ->get(),
        ]);
    }

    public function moderate(ModerateServiceRequest $request, Service $service): RedirectResponse
    {
        $this->authorize('approve', $service);

        $decision = $request->validated('decision');
        $reason = $request->validated('reason');

        $status = match ($decision) {
            'approved' => Service::STATUS_APPROVED,
            'rejected' => Service::STATUS_REJECTED,
            'suspended' => Service::STATUS_SUSPENDED,
        };

        $service->update([
            'status' => $status,
            'rejection_reason' => $reason,
        ]);

        return back()->with('success', 'La décision de modération a été enregistrée.');
    }
}
