<?php

namespace App\Policies;

use App\Models\SupplierSanction;
use App\Models\User;

class SupplierSanctionPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, SupplierSanction $sanction): bool
    {
        return $user->id === $sanction->supplier_id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SupplierSanction $sanction): bool
    {
        return false;
    }
}
