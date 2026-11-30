<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Quote;
use App\Models\Review;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(ServiceRequest $demande): View
    {
        $this->authorize('create', [Review::class, $demande]);

        return view('reviews.create', ['request' => $demande->load('service')]);
    }

    public function store(StoreReviewRequest $reviewRequest, ServiceRequest $demande): RedirectResponse
    {
        $this->authorize('create', [Review::class, $demande]);

        $supplierId = $demande->supplier_id ?? Quote::query()
            ->where('request_id', $demande->id)
            ->where('status', Quote::STATUS_ACCEPTED)
            ->value('supplier_id');

        abort_if($supplierId === null, 422, 'Aucun fournisseur n’est associé à cette prestation.');

        Review::query()->create([
            'request_id' => $demande->id,
            'client_id' => $demande->client_id,
            'supplier_id' => $supplierId,
            'service_id' => $demande->service_id,
        ] + $reviewRequest->validated());

        return redirect()->route('requests.show', $demande)
            ->with('success', 'Merci, votre avis a été publié.');
    }
}
