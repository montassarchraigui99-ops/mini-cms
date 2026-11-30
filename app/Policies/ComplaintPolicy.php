<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\ServiceRequest;
use App\Models\User;

class ComplaintPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Complaint $complaint): bool
    {
        return $user->id === $complaint->client_id;
    }

    public function create(User $user, ?ServiceRequest $request = null): bool
    {
        if (! $user->isClient() || ! $user->isActiveAccount()) {
            return false;
        }

        return $request === null || $request->client_id === $user->id;
    }

    public function update(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin();
    }
}
