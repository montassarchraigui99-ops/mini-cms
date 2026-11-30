<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandRequest;
use App\Models\Notification;
use App\Models\RequestRecipient;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $requests = $user->isSupplier()
            ? ServiceRequest::query()
                ->with(['client', 'category', 'service', 'quotes.supplier.supplierProfile'])
                ->where(fn ($query) => $query
                    ->where('supplier_id', $user->id)
                    ->orWhereHas('recipients', fn ($recipientQuery) => $recipientQuery->where('supplier_id', $user->id)))
                ->latest()
                ->get()
            : $user->sentRequests()
                ->with(['client', 'category', 'service', 'quotes.supplier.supplierProfile'])
                ->latest()
                ->get();

        return view('requests.index', ['requests' => $requests]);
    }

    public function create(): View
    {
        $this->authorize('create', ServiceRequest::class);

        return view('requests.create', [
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
            'services' => Service::query()->with(['category', 'supplier.supplierProfile'])->approved()->latest()->get(),
            'suppliers' => User::query()
                ->with('supplierProfile')
                ->where('role', User::ROLE_SUPPLIER)
                ->where('account_status', User::STATUS_ACTIVE)
                ->whereHas('supplierProfile', fn ($query) => $query
                    ->where('verification_status', SupplierProfile::STATUS_APPROVED)
                    ->where('account_status', SupplierProfile::STATUS_ACTIVE))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreDemandRequest $request): RedirectResponse
    {
        $this->authorize('create', ServiceRequest::class);

        $validated = $request->validated();

        $serviceRequest = ServiceRequest::query()->create([
            'client_id' => Auth::id(),
            'service_id' => $validated['service_id'] ?? null,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'desired_date' => $validated['desired_date'] ?? null,
            'status' => ServiceRequest::STATUS_PENDING,
        ]);

        foreach ($this->recipientIds($validated) as $supplierId) {
            RequestRecipient::query()->create([
                'request_id' => $serviceRequest->id,
                'supplier_id' => $supplierId,
            ]);

            Notification::query()->create([
                'user_id' => $supplierId,
                'type' => 'new_request',
                'message' => 'Une nouvelle demande correspond à vos services : '.$serviceRequest->title,
            ]);
        }

        return redirect()->route('requests.show', $serviceRequest)
            ->with('success', 'Votre demande est publiée. Vous recevrez les devis des fournisseurs.');
    }

    public function show(ServiceRequest $demande): View
    {
        $this->authorize('view', $demande);

        /** @var User $user */
        $user = Auth::user();
        $seesAllQuotes = $user->isClient() || $user->isAdmin();

        $demande->load([
            'client',
            'supplier.supplierProfile',
            'category',
            'service',
            'quotes' => fn ($query) => $query
                ->with('supplier.supplierProfile')
                ->when(! $seesAllQuotes, fn ($quoteQuery) => $quoteQuery->where('supplier_id', $user->id))
                ->latest(),
            'conversation',
            'review',
            'histories' => fn ($query) => $query->with('actor')->latest(),
            'recipients.supplier.supplierProfile',
        ]);

        return view('requests.show', ['request' => $demande]);
    }

    public function cancel(ServiceRequest $demande): RedirectResponse
    {
        $this->authorize('cancel', $demande);
        $demande->transitionTo(ServiceRequest::STATUS_CANCELLED, Auth::user());

        return back()->with('success', 'La demande a été annulée.');
    }

    public function start(ServiceRequest $demande): RedirectResponse
    {
        $this->authorize('start', $demande);
        $demande->transitionTo(ServiceRequest::STATUS_IN_PROGRESS, Auth::user());

        return back()->with('success', 'La prestation est en cours.');
    }

    public function complete(ServiceRequest $demande): RedirectResponse
    {
        $this->authorize('complete', $demande);
        $demande->transitionTo(ServiceRequest::STATUS_COMPLETED, Auth::user());

        return back()->with('success', 'La prestation est terminée. Le client peut maintenant publier un avis.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<int, int>
     */
    private function recipientIds(array $validated): array
    {
        $ids = collect($validated['supplier_ids'] ?? [])
            ->map(fn ($id): int => (int) $id)
            ->filter();

        $serviceId = $validated['service_id'] ?? null;

        if ($serviceId !== null) {
            $supplierId = Service::query()->where('id', $serviceId)->value('supplier_id');

            if ($supplierId !== null) {
                $ids->push((int) $supplierId);
            }
        }

        return $ids->unique()->map(fn ($id): int => $id)->all();
    }
}
