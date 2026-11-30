<?php

namespace App\Policies;

use App\Models\SupplierProfile;
use App\Models\User;

class SupplierProfilePolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SupplierProfile $profile): bool
    {
        return $profile->isPubliclyVisible() || $user->id === $profile->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isSupplier()
            && $user->isActiveAccount()
            && ! $user->supplierProfile()->exists();
    }

    public function update(User $user, SupplierProfile $profile): bool
    {
        return $user->id === $profile->user_id && $user->isSupplier() && $user->isActiveAccount();
    }
}
