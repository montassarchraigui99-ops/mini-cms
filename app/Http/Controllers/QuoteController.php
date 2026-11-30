<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Models\Conversation;
use App\Models\Quote;
use App\Models\RequestRecipient;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $quotes = Quote::query()
            ->with(['request.client', 'supplier.supplierProfile'])
            ->where(function ($query) use ($user): void {
                $query->where('supplier_id', $user->id)
                    ->orWhereHas('request', fn ($requestQuery) => $requestQuery->where('client_id', $user->id));
            })
            ->latest()
            ->get();

        return view('quotes.index', ['quotes' => $quotes]);
    }

    public function create(ServiceRequest $demande): View
    {
        $this->authorize('create', [Quote::class, $demande]);

        return view('quotes.create', [
            'request' => $demande->load(['client', 'service', 'category']),
        ]);
    }

    public function store(StoreQuoteRequest $quoteRequest, ServiceRequest $demande): RedirectResponse
    {
        $this->authorize('create', [Quote::class, $demande]);

        $exists = Quote::query()
            ->where('request_id', $demande->id)
            ->where('supplier_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->withErrors(['price' => 'Vous avez déjà envoyé un devis pour cette demande.']);
        }

        $quote = Quote::query()->create([
            'request_id' => $demande->id,
            'supplier_id' => Auth::id(),
        ] + $quoteRequest->validated());

        RequestRecipient::query()->where('request_id', $demande->id)
            ->where('supplier_id', Auth::id())
            ->update(['response_status' => RequestRecipient::RESPONSE_RESPONDED]);

        $demande->transitionTo(ServiceRequest::STATUS_QUOTED, Auth::user());

        return redirect()->route('requests.show', $demande)
            ->with('success', 'Votre devis a été envoyé au client.');
    }

    public function accept(Quote $devis): RedirectResponse
    {
        $this->authorize('accept', $devis);

        $serviceRequest = ServiceRequest::query()->findOrFail($devis->request_id);

        DB::transaction(function () use ($devis, $serviceRequest): void {
            $devis->update(['status' => Quote::STATUS_ACCEPTED]);

            Quote::query()
                ->where('request_id', $serviceRequest->id)
                ->whereKeyNot($devis->id)
                ->update(['status' => Quote::STATUS_DECLINED]);

            $serviceRequest->update(['supplier_id' => $devis->supplier_id]);
            $serviceRequest->transitionTo(ServiceRequest::STATUS_ACCEPTED, Auth::user());

            Conversation::query()->firstOrCreate([
                'request_id' => $serviceRequest->id,
            ], [
                'client_id' => $serviceRequest->client_id,
                'supplier_id' => $devis->supplier_id,
            ]);
        });

        return redirect()->route('requests.show', $serviceRequest)
            ->with('success', 'Le devis est accepté. Vous pouvez maintenant échanger avec le fournisseur.');
    }

    public function decline(Quote $devis): RedirectResponse
    {
        $this->authorize('decline', $devis);
        $devis->update(['status' => Quote::STATUS_DECLINED]);

        return back()->with('success', 'Le devis a été refusé.');
    }
}
