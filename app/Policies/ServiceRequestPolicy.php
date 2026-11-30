<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;

class ServiceRequestPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ServiceRequest $request): bool
    {
        return $request->isParticipant($user);
    }

    public function create(User $user): bool
    {
        return $user->isClient() && $user->isActiveAccount();
    }

    public function cancel(User $user, ServiceRequest $request): bool
    {
        return $user->id === $request->client_id
            && in_array($request->status, [ServiceRequest::STATUS_PENDING, ServiceRequest::STATUS_QUOTED], true);
    }

    public function start(User $user, ServiceRequest $request): bool
    {
        return $user->id === $request->supplier_id
            && $user->canOperateAsSupplier()
            && $request->status === ServiceRequest::STATUS_ACCEPTED;
    }

    public function complete(User $user, ServiceRequest $request): bool
    {
        return $user->id === $request->supplier_id
            && $user->canOperateAsSupplier()
            && $request->status === ServiceRequest::STATUS_IN_PROGRESS;
    }
}
