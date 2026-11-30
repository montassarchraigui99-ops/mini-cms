<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isSupplier(), 403);

        return view('services.index', [
            'services' => $user->services()->with('category')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('services.create', [
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOfferRequest $request): RedirectResponse
    {
        $this->authorize('create', Service::class);

        $data = $request->safe()->except(['image', 'status']);
        $data['supplier_id'] = Auth::id();
        $data['status'] = Service::STATUS_DRAFT;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        Service::query()->create($data);

        return redirect()->route('supplier.dashboard')
            ->with('success', 'Votre service est enregistré comme brouillon. Soumettez-le pour validation.');
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('services.edit', [
            'service' => $service,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreOfferRequest $request, Service $service): RedirectResponse
    {
        $this->authorize('update', $service);

        $data = $request->safe()->except(['image', 'status']);
        $needsNewModeration = $service->status === Service::STATUS_APPROVED;

        if ($needsNewModeration) {
            $data['status'] = Service::STATUS_PENDING;
            $data['rejection_reason'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        $message = $needsNewModeration
            ? 'Le service a été mis à jour et soumis à une nouvelle validation.'
            : 'Le service a été mis à jour.';

        return redirect()->route('supplier.dashboard')->with('success', $message);
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('delete', $service);
        $service->delete();

        return redirect()->route('supplier.dashboard')->with('success', 'Le service a été supprimé.');
    }

    public function submit(Service $service): RedirectResponse
    {
        $this->authorize('submit', $service);

        if (! in_array($service->status, [Service::STATUS_DRAFT, Service::STATUS_REJECTED], true)) {
            return back()->withErrors(['status' => 'Ce service ne peut pas être soumis à la validation.']);
        }

        $service->update([
            'status' => Service::STATUS_PENDING,
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Le service a été soumis à la validation de l’administration.');
    }
}
