<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Service $service): bool
    {
        return $service->status === Service::STATUS_APPROVED
            || $user->id === $service->supplier_id;
    }

    public function create(User $user): bool
    {
        return $user->canOperateAsSupplier();
    }

    public function update(User $user, Service $service): bool
    {
        return $user->id === $service->supplier_id && $user->canOperateAsSupplier();
    }

    public function delete(User $user, Service $service): bool
    {
        return $this->update($user, $service);
    }

    public function submit(User $user, Service $service): bool
    {
        return $this->update($user, $service);
    }

    public function approve(User $user, Service $service): bool
    {
        return false;
    }

    public function reject(User $user, Service $service): bool
    {
        return false;
    }

    public function suspend(User $user, Service $service): bool
    {
        return false;
    }
}
