<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, User $target): bool
    {
        return $user->id === $target->id;
    }

    public function update(User $user, User $target): bool
    {
        return $user->id === $target->id;
    }

    public function approve(User $user, User $target): bool
    {
        return false;
    }

    public function suspend(User $user, User $target): bool
    {
        return false;
    }

    public function ban(User $user, User $target): bool
    {
        return false;
    }

    public function reactivate(User $user, User $target): bool
    {
        return false;
    }
}
