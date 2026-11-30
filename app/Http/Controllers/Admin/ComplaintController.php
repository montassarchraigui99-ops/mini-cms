<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateComplaintRequest;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        return view('admin.complaints.index', [
            'complaints' => Complaint::query()
                ->with(['client', 'request', 'admin'])
                ->latest()
                ->get(),
        ]);
    }

    public function show(Complaint $reclamation): View
    {
        return view('admin.complaints.show', [
            'complaint' => $reclamation->load(['client', 'request', 'admin']),
        ]);
    }

    public function update(UpdateComplaintRequest $request, Complaint $reclamation): RedirectResponse
    {
        $this->authorize('update', $reclamation);

        $reclamation->update([
            'status' => $request->validated('status'),
            'decision' => $request->validated('decision'),
            'admin_id' => Auth::id(),
        ]);

        return redirect()->route('admin.complaints.show', $reclamation)
            ->with('success', 'La réclamation a été mise à jour.');
    }
}
