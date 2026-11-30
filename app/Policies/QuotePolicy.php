<?php

namespace App\Policies;

use App\Models\Quote;
use App\Models\ServiceRequest;
use App\Models\User;

class QuotePolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Quote $quote): bool
    {
        $request = ServiceRequest::query()->find($quote->request_id);

        return $request?->isParticipant($user) === true;
    }

    public function create(User $user, ServiceRequest $request): bool
    {
        if (! $user->canOperateAsSupplier()) {
            return false;
        }

        if (! in_array($request->status, [ServiceRequest::STATUS_PENDING, ServiceRequest::STATUS_QUOTED], true)) {
            return false;
        }

        return $request->supplier_id === $user->id
            || $request->recipients()->where('supplier_id', $user->id)->exists();
    }

    public function accept(User $user, Quote $quote): bool
    {
        $request = ServiceRequest::query()->find($quote->request_id);

        return $request !== null
            && $user->id === $request->client_id
            && $quote->isPending()
            && in_array($request->status, [ServiceRequest::STATUS_PENDING, ServiceRequest::STATUS_QUOTED], true);
    }

    public function decline(User $user, Quote $quote): bool
    {
        $request = ServiceRequest::query()->find($quote->request_id);

        return $request !== null
            && $user->id === $request->client_id
            && $quote->isPending();
    }
}
