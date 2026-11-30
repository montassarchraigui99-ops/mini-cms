<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', Complaint::class);

        /** @var User $user */
        $user = Auth::user();

        return view('complaints.create', [
            'requests' => $user->sentRequests()
                ->get(['id', 'title', 'status']),
        ]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $requestId = $request->integer('request_id');
        $serviceRequest = $requestId > 0
            ? ServiceRequest::query()->find($requestId)
            : null;

        $this->authorize('create', [Complaint::class, $serviceRequest]);

        Complaint::query()->create([
            'client_id' => Auth::id(),
        ] + $request->validated());

        return redirect()->route('complaints.index')
            ->with('success', 'Votre réclamation a été transmise à l’administration.');
    }

    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('complaints.index', [
            'complaints' => $user->complaints()
                ->with('request')
                ->latest()
                ->get(),
        ]);
    }

    public function show(Complaint $reclamation): View
    {
        $this->authorize('view', $reclamation);

        return view('complaints.show', [
            'complaint' => $reclamation->load(['request', 'admin']),
        ]);
    }
}
